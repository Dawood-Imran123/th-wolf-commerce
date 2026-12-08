<?php
// Stored beside contact-db.php in public_html. Never expose or commit secrets.
if (!defined('WOLF_CONTACT_CONFIG_ACCESS') || WOLF_CONTACT_CONFIG_ACCESS !== true) {
    http_response_code(404);
    exit;
}

return [
    'db_host' => 'localhost',
    'db_name' => 'vnqdzcaryn',
    'db_user' => 'vnqdzcaryn',
    'db_password' => 'k7NPV6GVp8',
    'smtp_host' => 'smtp.titan.email',
    'smtp_port' => 587,
    'smtp_username' => 'info@thewolfcommerce.com',
    'smtp_password' => 'APW1B4P7L5R57ZSZ',
    'admin_email' => 'info@thewolfcommerce.com',
    'brand_name' => 'The Wolf Commerce',
];
