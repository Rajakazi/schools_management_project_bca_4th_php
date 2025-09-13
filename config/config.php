<?php
// config/config.php
// DB connection (PDO), globals
session_start();

$DB_HOST = '127.0.0.1';
$DB_NAME = 'school_db';
$DB_USER = 'root';
$DB_PASS = 'Milan@1234';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    die("DB Connection error: " . $e->getMessage());
}

// base url (update if needed)
define('BASE_URL', '/school_management_system');

// helper
function h($v){ return htmlspecialchars($v, ENT_QUOTES); }
function url($path){ return BASE_URL . $path; }
