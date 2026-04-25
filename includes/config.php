<?php
/**
 * Ousted Biler — central configuration.
 *
 * Hosting: one.com (PHP 8+, no MySQL needed). Cars are stored as JSON,
 * uploaded images are written to /uploads/cars/.
 */

if (!defined('OB_BOOT')) {
    define('OB_BOOT', 1);

    define('OB_ROOT',     dirname(__DIR__));
    define('OB_DATA',     OB_ROOT . '/data');
    define('OB_UPLOADS',  OB_ROOT . '/uploads/cars');
    define('OB_CARS_DB',  OB_DATA . '/cars.json');
    define('OB_ADMIN_DB', OB_DATA . '/admin.json');

    // Public-facing URL prefixes (relative to site root).
    define('OB_UPLOADS_URL', 'uploads/cars');
    define('OB_ASSETS_URL',  'assets/cars');

    // Limits for image uploads.
    define('OB_MAX_UPLOAD_BYTES', 8 * 1024 * 1024);  // 8 MB per file
    define('OB_ALLOWED_IMAGE_EXT', ['jpg', 'jpeg', 'png', 'webp']);

    if (session_status() === PHP_SESSION_NONE) {
        session_name('OB_ADMIN');
        session_start();
    }

    // Ensure directories exist (one.com FTP upload should create them, but
    // double-check at runtime so first-run is friction-free).
    foreach ([OB_DATA, OB_UPLOADS] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }
}
