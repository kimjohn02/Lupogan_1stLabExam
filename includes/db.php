<?php
// ════════════════════════════════════════════
//  includes/config.php — Database Configuration
//  Edit the values below to match your server.
// ════════════════════════════════════════════

define('DB_HOST',     'localhost');
define('DB_USER',     'root');       // your MySQL username
define('DB_PASS',     '');           // your MySQL password
define('DB_NAME',     'student_management');
define('DB_CHARSET',  'utf8mb4');

// ─────────────────────────────────────────────
//  getDB() — Returns a MySQLi connection.
//  Call this in any page that needs the DB.
// ─────────────────────────────────────────────
function getDB(): mysqli {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('Database connection failed: ' . $conn->connect_error);
    }
    $conn->set_charset(DB_CHARSET);
    return $conn;
}

// Start session for login state
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ─────────────────────────────────────────────
//  requireLogin() — Redirect to login if not
//  authenticated. Call at top of protected pages.
// ─────────────────────────────────────────────
function requireLogin(): void {
    if (empty($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }
}
