<?php
// Konfigurasi database PostgreSQL
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '5432');
define('DB_USER', getenv('DB_USER') ?: 'admin');
define('DB_PASS', getenv('DB_PASS') ?: 'admin');
define('DB_NAME', getenv('DB_NAME') ?: 'assetmanagement');

// Base path
define('BASE_PATH', __DIR__ . '/../');
define('UPLOAD_DIR', BASE_PATH . 'uploads');

// Dev mode (tampilkan info debug di halaman login). Ubah ke false untuk produksi.
if (!defined('DEV_MODE')) {
    define('DEV_MODE', true);
}

if (!is_dir(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0777, true);
}
?>