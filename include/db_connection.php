<?php
// filepath: c:\xampp\htdocs\hotel\include\db_connection.php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_secure' => isset($_SERVER['HTTPS']),
        'cookie_httponly' => true,
        'use_strict_mode' => true
    ]);
}

// Database configuration - only define if not already defined
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', 'hotel');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');

// Global database connection variable
$con = null;

// Only establish connection if not already connected
if ($con === null) {
    try {
        // Establish MySQLi connection
        $con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // Check connection
        if (mysqli_connect_errno()) {
            throw new RuntimeException("Database connection failed: " . mysqli_connect_error());
        }
    } catch (RuntimeException $e) {
        error_log($e->getMessage());
        die("We're experiencing technical difficulties. Please try again later.");
    }
}

// Only declare function if it doesn't already exist
if (!function_exists('getDBConnection')) {
    /**
     * Get the database connection
     * @return mysqli
     */
    function getDBConnection(): mysqli {
        global $con;
        if ($con === null) {
            throw new RuntimeException("Database connection not initialized");
        }
        return $con;
    }
}
?>