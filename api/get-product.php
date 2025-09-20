<?php
require_once '../config.php';
require_once '../functions.php';

// CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Check if ID parameter is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    sendErrorResponse('Ürün ID\'si gerekli', 400);
}

$product_id = (int)$_GET['id'];

// Validate ID
if ($product_id <= 0) {
    sendErrorResponse('Geçersiz ürün ID\'si', 400);
}

try {
    // Get product from database
    $product = getProductById($pdo, $product_id);
    
    if (!$product) {
        sendErrorResponse('Ürün bulunamadı', 404);
    }
    
    // Return product data
    sendSuccessResponse($product, 'Ürün başarıyla getirildi');
    
} catch (Exception $e) {
    error_log("Product API Error: " . $e->getMessage());
    sendErrorResponse('Sunucu hatası', 500);
}
?>
