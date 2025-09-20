<?php
// Veritabanı bağlantı ayarları
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pastane_db');

// Veritabanı bağlantısı
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}

// Site ayarları
define('SITE_URL', 'http://localhost/pastane-website');
define('SITE_NAME', 'Lezzetin Sanatla Buluştuğu Yer');
define('SITE_DESCRIPTION', 'Tatlıya Dair Her Şey');

// QR kod ayarları
define('QR_SIZE', 300);
define('QR_MARGIN', 10);
?>
