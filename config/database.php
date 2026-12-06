<?php
// ============================================================
// config/database.php
// Konfigurasi koneksi database PDO
// ============================================================

define('DB_HOST',    'localhost');
define('DB_NAME',    'warung_db');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');
define('DB_PORT',    '3306');

// Base URL aplikasi (otomatis mendeteksi host & folder public)
$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
define('BASE_URL', $scheme . '://' . $host . $basePath);

// App info
define('APP_NAME',   'Warung Bu Wawat');
define('APP_OWNER',  'Ibu Watini');
define('APP_CITY',   'Balikpapan');
