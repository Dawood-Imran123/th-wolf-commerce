<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

ini_set('display_errors', '0');
ini_set('log_errors', '1');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/contact-db.php';

function wolfRedirect(string $status, string $message, array $old = []): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $_SESSION['wolf_contact_flash'] = compact('status', 'message', 'old');
    session_write_close();
    header('Location: contact.php#form', true, 303);
    exit;
}
function wolfInput(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}
function wolfLength(string $s): int
{
    return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
}
function wolfEsc(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function wolfMailer(array $config): PHPMailer
{
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $config['smtp_host'];
    $mail->SMTPAuth = true;
    $mail->Username = $config['smtp_username'];
    $mail->Password = $config['smtp_password'];
    $mail->Port = (int)$config['smtp_port'];
    if (!in_array($mail->Port, [465, 587], true)) {
        throw new RuntimeException('Invalid SMTP port.');
    }
    $mail->SMTPSecure = $mail->Port === 465 ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Timeout = 20;
    $mail->SMTPDebug = 0;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($config['smtp_username'], $config['brand_name']);
    return $mail;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: contact.php#form', true, 303);
    exit;
}
$token = wolfInput('csrf_token');
if (empty($_SESSION['wolf_contact_csrf']) || !hash_equals($_SESSION['wolf_contact_csrf'], $token)) {
    wolfRedirect('error', 'Your session expired. Please try again.');
}
if (wolfInput('website_check') !== '') {
    wolfRedirect('error', 'Unable to submit this request.');
}
if (time() - (int)($_SESSION['wolf_contact_last_submit'] ?? 0) < 30) {
    wolfRedirect('error', 'Please wait 30 seconds before submitting another inquiry.');
}
$fields = ['full_name' => 150, 'email' => 254, 'phone' => 40, 'company_name' => 180, 'marketplace' => 60, 'monthly_revenue' => 30, 'message' => 5000];
$data = [];
$errors = [];
foreach ($fields as $key => $max) {
    $data[$key] = wolfInput($key);
    if (wolfLength($data[$key]) > $max || !preg_match('//u', $data[$key])) {
        $errors[] = 'Invalid or too long: ' . str_replace('_', ' ', $key);
        $data[$key] = '';
    }
}
if ($data['full_name'] === '') {
    $errors[] = 'Full name is required.';
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
if ($data['phone'] !== '' && (!preg_match('/^[0-9+().\s-]+$/D', $data['phone']) || strlen(preg_replace('/\D/', '', $data['phone'])) < 7)) {
    $errors[] = 'Enter a valid phone number.';
}
$marketplaces = ['Amazon' => 'Amazon Automation', 'eBay' => 'eBay Automation', 'Etsy' => 'Etsy Automation', 'Walmart' => 'Walmart Automation', 'Shopify' => 'Shopify Automation', 'TikTok Shop' => 'TikTok Shop Automation'];
$revenues = ['0-10k' => '$0 - $10k', '10k-50k' => '$10k - $50k', '50k-250k' => '$50k - $250k', '250k-1m' => '$250k - $1M', '1m+' => '$1M+'];
if ($data['marketplace'] !== '' && !isset($marketplaces[$data['marketplace']])) {
    $errors[] = 'Select a valid marketplace.';
}
if ($data['monthly_revenue'] !== '' && !isset($revenues[$data['monthly_revenue']])) {
    $errors[] = 'Select a valid revenue range.';
}
if ($errors) {
    wolfRedirect('error', implode(' ', $errors), $data);
}
try {
    $dbStage = 'configuration';
    $config = wolfContactConfig();
    $dbStage = 'connection';
    $pdo = wolfContactPdo($config);
    $dbStage = 'insert';
    $stmt = $pdo->prepare('INSERT INTO wolf_contact_submissions (full_name,email,phone,company_name,marketplace,monthly_revenue,message) VALUES (:full_name,:email,:phone,:company_name,:marketplace,:monthly_revenue,:message)');
    $params = $data;
    foreach (['phone', 'company_name', 'marketplace', 'monthly_revenue', 'message'] as $key) {
        if ($params[$key] === '') {
            $params[$key] = null;
        }
    }
    $stmt->execute($params);
    $id = (int)$pdo->lastInsertId();
} catch (Throwable $e) {
    error_log('[WOLF CONTACT DATABASE] [' . $dbStage . '] ' . $e->getMessage());
    wolfRedirect('error', 'Unable to save your inquiry. Please try again later or email us directly.', $data);
}
// Prevent accidental repeat submits, then release session lock before SMTP.
$_SESSION['wolf_contact_last_submit'] = time();
$_SESSION['wolf_contact_csrf'] = bin2hex(random_bytes(32));
session_write_close();
$adminSent = false;
$replySent = false;
$mailErrors = [];
try {
    require_once __DIR__ . '/vendor/autoload.php';
    if (empty($config['smtp_password']) || $config['smtp_password'] === 'REPLACE_WITH_TITAN_APP_PASSWORD') {
        throw new RuntimeException('Titan app password not configured.');
    }
    $mail = wolfMailer($config);
    $mail->addAddress($config['admin_email'], $config['brand_name']);
    $mail->addReplyTo($data['email']);
    $mail->Subject = 'New Contact Form Inquiry #' . $id . ' | The Wolf Commerce';
    $details = ['Full Name' => $data['full_name'], 'Email' => $data['email'], 'Phone' => $data['phone'], 'Company' => $data['company_name'], 'Marketplace' => $marketplaces[$data['marketplace']] ?? '', 'Monthly Revenue' => $revenues[$data['monthly_revenue']] ?? '', 'Message' => $data['message']];
    $rows = '';
    $plain = "New inquiry #$id\n\n";
    foreach ($details as $label => $value) {
        $value = $value === '' ? 'Not provided' : $value;
        $rows .= '<tr><td style="padding:12px;background:#f1f7f5;width:34%;font-weight:bold">' . wolfEsc($label) . '</td><td style="padding:12px;border-bottom:1px solid #e3e9e7;overflow-wrap:anywhere">' . nl2br(wolfEsc($value)) . '</td></tr>';
        $plain .= "$label: $value\n";
    }
    $mail->isHTML(true);
    $mail->Body = '<div style="font-family:Arial,sans-serif;max-width:680px;color:#152620"><div style="background:#000;padding:24px;color:#07D6A0;font-size:22px;font-weight:bold">The Wolf Commerce</div><h2>New Contact Form Inquiry #' . $id . '</h2><table style="border-collapse:collapse;width:100%">' . $rows . '</table><p>Reply to this email to contact the customer.</p></div>';
    $mail->AltBody = $plain;
    $mail->send();
    $adminSent = true;
} catch (Throwable $e) {
    $mailErrors[] = 'ADMIN: ' . $e->getMessage();
    error_log('[WOLF CONTACT ADMIN] ' . $e->getMessage());
}
// Only send confirmation once admin SMTP succeeded. No user-entered text is echoed to arbitrary recipients.
if ($adminSent) {
    try {
        $reply = wolfMailer($config);
        $reply->addAddress($data['email']);
        $reply->addReplyTo($config['admin_email'], $config['brand_name']);
        $reply->Subject = 'Thank you for contacting The Wolf Commerce';
        $reply->isHTML(true);
        $reply->Body = '<div style="font-family:Arial,sans-serif;max-width:620px;color:#152620"><div style="background:#000;padding:24px;color:#07D6A0;font-size:22px;font-weight:bold">The Wolf Commerce</div><h2>Thank you for reaching out!</h2><p>We have received your inquiry. Our team aims to respond within 24 hours.</p><p>Reference: #' . $id . '</p><p>For assistance, contact <a href="mailto:info@thewolfcommerce.com">info@thewolfcommerce.com</a> or call <a href="tel:+12254630361">+1 225-463-0361</a>.</p><p>Best regards,<br>The Wolf Commerce Team</p></div>';
        $reply->AltBody = "Thank you for contacting The Wolf Commerce. We have received your inquiry #$id. Our team aims to respond within 24 hours. Contact info@thewolfcommerce.com or +1 225-463-0361.";
        $reply->send();
        $replySent = true;
    } catch (Throwable $e) {
        $mailErrors[] = 'AUTO-REPLY: ' . $e->getMessage();
        error_log('[WOLF CONTACT AUTO-REPLY] ' . $e->getMessage());
    }
}
try {
    $stmt = $pdo->prepare('UPDATE wolf_contact_submissions SET email_sent=?, auto_reply_sent=?, email_error=? WHERE id=?');
    $stmt->execute([(int)$adminSent, (int)$replySent, $mailErrors ? implode(' | ', $mailErrors) : null, $id]);
} catch (Throwable $e) {
    error_log('[WOLF CONTACT STATUS] ' . $e->getMessage());
}
if ($adminSent) {
    wolfRedirect('success', 'Thank you! Your inquiry has been submitted. Reference #' . $id . '.');
}
wolfRedirect('saved', 'Your inquiry has been saved (reference #' . $id . '), but the email notification could not be sent. For urgent help, email info@thewolfcommerce.com.');
