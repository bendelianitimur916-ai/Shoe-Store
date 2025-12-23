<?php
// Настройки сайта
define('SITE_NAME', 'Магазин обуви');
define('SITE_URL', 'http://localhost/shoe-store/');
define('BASE_PATH', __DIR__ . '/../');

// Настройки базы данных
define('DB_PATH', BASE_PATH . 'storage/database.sqlite');

// Настройки загрузки файлов
define('UPLOAD_PATH', BASE_PATH . 'uploads/products/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_TYPES', ['image/jpeg', 'image/png', 'image/gif']);

// Настройки сессии
session_start();
?>