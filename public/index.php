<?php
/**
 * Front Controller CampRent
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Helpers.php';

// Autoloader sederhana sesuai standar folder app/
spl_autoload_register(function (string $class): void {
    $directories = [
        __DIR__ . '/../app/Core/',
        __DIR__ . '/../app/Models/',
        __DIR__ . '/../app/Controllers/',
    ];

    foreach ($directories as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

try {
    $router = new Router();
    $router->dispatch();
} catch (PDOException $e) {
    http_response_code(500);
    echo '<div style="font-family:sans-serif;max-width:600px;margin:50px auto;padding:20px;border:1px solid #f5c2c7;background:#f8d7da;color:#842029;border-radius:8px;">';
    echo '<h3>Koneksi Database Gagal</h3>';
    echo '<p>Pastikan layanan MySQL aktif, database <code>camprent_db</code> sudah di-import dari <code>database/schema.sql</code>, dan pengaturan di <code>config/config.php</code> sudah sesuai.</p>';
    echo '<small>Detail: ' . htmlspecialchars($e->getMessage()) . '</small>';
    echo '</div>';
}
