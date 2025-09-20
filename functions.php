<?php
// Veritabanı fonksiyonları

/**
 * Tüm ürünleri getir
 */
function getAllProducts($pdo, $category = '') {
    try {
        if (!empty($category)) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY category, name");
            $stmt->execute([$category]);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM products ORDER BY category, name");
            $stmt->execute();
        }
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        error_log("Ürün getirme hatası: " . $e->getMessage());
        return [];
    }
}

/**
 * Öne çıkan ürünleri getir (ilk 6 ürün)
 */
function getFeaturedProducts($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM products ORDER BY id LIMIT 6");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        error_log("Öne çıkan ürün getirme hatası: " . $e->getMessage());
        return [];
    }
}

/**
 * Kategorileri getir
 */
function getCategories($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT DISTINCT category FROM products ORDER BY category");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        error_log("Kategori getirme hatası: " . $e->getMessage());
        return [];
    }
}

/**
 * ID'ye göre ürün getir
 */
function getProductById($pdo, $id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch(PDOException $e) {
        error_log("Ürün getirme hatası: " . $e->getMessage());
        return false;
    }
}

/**
 * Kategoriye göre ürün sayısını getir
 */
function getProductCountByCategory($pdo, $category) {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE category = ?");
        $stmt->execute([$category]);
        $result = $stmt->fetch();
        return $result['count'];
    } catch(PDOException $e) {
        error_log("Ürün sayısı getirme hatası: " . $e->getMessage());
        return 0;
    }
}

/**
 * Ürün arama
 */
function searchProducts($pdo, $search_term) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY name");
        $search_pattern = "%{$search_term}%";
        $stmt->execute([$search_pattern, $search_pattern]);
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        error_log("Ürün arama hatası: " . $e->getMessage());
        return [];
    }
}

/**
 * QR kod URL'si oluştur
 */
function generateQRUrl($menu_url) {
    return "https://api.qrserver.com/v1/create-qr-code/?size=" . QR_SIZE . "x" . QR_SIZE . "&data=" . urlencode($menu_url);
}

/**
 * Menü URL'si oluştur
 */
function getMenuUrl() {
    return SITE_URL . "/menu.php";
}

/**
 * Güvenli HTML çıktısı
 */
function safeOutput($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Para formatı
 */
function formatPrice($price) {
    return number_format($price, 2) . ' ₺';
}

/**
 * Tarih formatı
 */
function formatDate($date) {
    return date('d.m.Y H:i', strtotime($date));
}

/**
 * Resim URL'sini kontrol et ve varsayılan resim döndür
 */
function getImageUrl($image_url) {
    if (empty($image_url)) {
        return 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=300&fit=crop';
    }
    return $image_url;
}

/**
 * Sayfa başlığı oluştur
 */
function getPageTitle($page_name = '') {
    $base_title = SITE_NAME;
    if (!empty($page_name)) {
        return $page_name . ' - ' . $base_title;
    }
    return $base_title;
}

/**
 * Meta açıklama oluştur
 */
function getMetaDescription($description = '') {
    if (!empty($description)) {
        return $description;
    }
    return SITE_DESCRIPTION;
}

/**
 * JSON response gönder
 */
function sendJsonResponse($data, $status_code = 200) {
    http_response_code($status_code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Hata response gönder
 */
function sendErrorResponse($message, $status_code = 400) {
    sendJsonResponse(['error' => $message], $status_code);
}

/**
 * Başarı response gönder
 */
function sendSuccessResponse($data = [], $message = 'İşlem başarılı') {
    sendJsonResponse(['success' => true, 'message' => $message, 'data' => $data]);
}
?>
