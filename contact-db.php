<?php
declare(strict_types=1);

// All contact PHP files are in the same public_html directory.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

function wolfContactConfig(): array
{
    $path = __DIR__ . '/wolf-contact-config.php';

    if (!is_file($path) || !is_readable($path)) {
        throw new RuntimeException('Contact configuration file missing or unreadable in public_html.');
    }

    if (!defined('WOLF_CONTACT_CONFIG_ACCESS')) {
        define('WOLF_CONTACT_CONFIG_ACCESS', true);
    }
    $config = require $path;

    if (!is_array($config)) {
        throw new RuntimeException('Invalid contact configuration format.');
    }

    foreach (['db_host', 'db_name', 'db_user', 'db_password', 'smtp_host', 'smtp_port', 'smtp_username', 'smtp_password', 'admin_email', 'brand_name'] as $key) {
        if (!array_key_exists($key, $config)) {
            throw new RuntimeException('Missing contact configuration key: ' . $key);
        }
    }

    return $config;
}

function wolfContactPdo(array $config): PDO
{
    if (!class_exists('PDO') || !in_array('mysql', PDO::getAvailableDrivers(), true)) {
        throw new RuntimeException('PDO MySQL extension is not enabled.');
    }
    if ($config['db_password'] === 'REPLACE_WITH_DATABASE_PASSWORD') {
        throw new RuntimeException('Contact database password has not been configured.');
    }

    return new PDO(
        'mysql:host=' . $config['db_host'] . ';dbname=' . $config['db_name'] . ';charset=utf8mb4',
        $config['db_user'],
        $config['db_password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}
