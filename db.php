<?php
/**
 * db.php - Database Configuration
 * Include this file in any page that needs database access
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'vnqdzcaryn');
define('DB_USER', 'vnqdzcaryn');
define('DB_PASS', 'k7NPV6GVp8');

// Create PDO connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    // Log error and show friendly message
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}
