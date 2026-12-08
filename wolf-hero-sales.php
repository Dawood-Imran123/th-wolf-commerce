<?php
/**
 * wolf-hero-sales.php
 * Public, read-only JSON for a DATABASE-BACKED ILLUSTRATIVE dashboard.
 * Server advances sample counters on elapsed time; NOT actual customer orders.
 * Requires the site's existing db.php ($pdo) and import of wolf_hero_sales.sql.
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');

function reply(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    reply(405, ['ok' => false, 'error' => 'Method not allowed']);
}

try {
    if (!is_file(__DIR__ . '/db.php')) {
        throw new RuntimeException('Database configuration missing');
    }
    // Use existing credentials; do not store credentials in this endpoint.
    require_once __DIR__ . '/db.php';
    if (!isset($pdo) || !($pdo instanceof PDO)) {
        throw new RuntimeException('PDO connection not available');
    }

    // InnoDB row locking ensures two visitors cannot increase the counter twice
    // for the same elapsed interval. Total progression does NOT depend on page views.
    $pdo->beginTransaction();
    $rows = $pdo->query(
        'SELECT marketplace, revenue_cents, source_kind, step_cents, interval_seconds, last_step_unix '
        . 'FROM wolf_hero_sales ORDER BY marketplace FOR UPDATE'
    )->fetchAll(PDO::FETCH_ASSOC);

    if (count($rows) !== 6) {
        throw new RuntimeException('Expected six seeded marketplace examples');
    }

    $now = time();
    $update = $pdo->prepare(
        'UPDATE wolf_hero_sales SET revenue_cents = ?, last_step_unix = ? WHERE marketplace = ?'
    );
    $result = [];
    foreach ($rows as $row) {
        $key = (string) $row['marketplace'];
        $value = (int) $row['revenue_cents'];
        $step = (int) $row['step_cents'];
        $interval = (int) $row['interval_seconds'];
        $last = (int) $row['last_step_unix'];
        $source = (string) $row['source_kind'];
        if (!in_array($key, ['amazon', 'walmart', 'shopify', 'tiktok', 'ebay', 'etsy'], true)
            || !in_array($source, ['reference_half', 'local_sample_half'], true)
            || $interval < 10 || $step < 1 || $value < 0) {
            throw new RuntimeException('Corrupt illustrative counter record');
        }
        $elapsed = max(0, $now - $last);
        $ticks = min(288, intdiv($elapsed, $interval)); // bounded catch-up for downtime
        if ($ticks > 0) {
            $value += $ticks * $step;
            $last += $ticks * $interval;
            $update->execute([$value, $last, $key]);
        }
        $result[$key] = [
            'revenue_cents' => $value,
            'source_kind' => $source,
        ];
    }
    $pdo->commit();
    reply(200, [
        'ok' => true,
        'mode' => 'illustrative_simulation',
        'verified_orders' => false,
        'description' => 'Database-synchronized sample counters, NOT live marketplace sales',
        'as_of_utc' => gmdate('c', $now),
        'marketplaces' => $result,
    ]);
} catch (Throwable $error) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Wolf demo sales endpoint error: ' . $error->getMessage());
    reply(503, [
        'ok' => false,
        'error' => 'Sample sales currently unavailable',
    ]);
}
