<?php
/**
 * Konfigurasi Utama Aplikasi CampRent
 */

date_default_timezone_set('Asia/Jakarta');

define('APP_NAME', 'CampRent Dashboard');
define('APP_VERSION', '1.0.0');

// Konfigurasi Database MySQL
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'camprent_db');
define('DB_USER', 'root');
define('DB_PASS', 'dian26');
define('DB_CHARSET', 'utf8mb4');

// Aturan Denda Default (Rupiah per hari keterlambatan)
define('DEFAULT_LATE_FEE_PER_DAY', 15000);

// Pengaturan Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
