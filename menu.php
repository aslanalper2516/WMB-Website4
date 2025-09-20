<?php
require_once 'config.php';
require_once 'functions.php';

// Kategori filtresi
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';

// Tüm ürünleri getir
$products = getAllProducts($pdo, $category_filter);

// Kategorileri getir
$categories = getCategories($pdo);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Menü</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h2>Lezzetin Sanatla Buluştuğu Yer</h2>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.php" class="nav-link">Ana Sayfa</a>
                </li>
                <li class="nav-item">
                    <a href="menu.php" class="nav-link active">Menü</a>
                </li>
                <li class="nav-item">
                    <a href="qr-menu.php" class="nav-link">QR Menü</a>
                </li>
                <li class="nav-item">
                    <a href="index.php#contact" class="nav-link">İletişim</a>
                </li>
            </ul>
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Menu Header -->
    <section class="menu-header">
        <div class="container">
            <div class="menu-header-content">
                <h1>Tatlıya Dair Her Şey</h1>
                <p>Geleneksel lezzetleri modern tekniklerle harmanlayarak hazırladığımız özel menümüz</p>
            </div>
        </div>
    </section>

    <!-- Category Filter -->
    <section class="category-filter">
        <div class="container">
            <div class="filter-buttons">
                <a href="menu.php" class="filter-btn <?php echo empty($category_filter) ? 'active' : ''; ?>">
                    Tümü
                </a>
                <?php foreach($categories as $category): ?>
                <a href="menu.php?category=<?php echo urlencode($category['category']); ?>" 
                   class="filter-btn <?php echo $category_filter === $category['category'] ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($category['category']); ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Menu Content -->
    <section class="menu-content">
        <div class="container">
            <?php if(empty($products)): ?>
                <div class="no-products">
                    <i class="fas fa-search"></i>
                    <h3>Bu kategoride ürün bulunamadı</h3>
                    <p>Lütfen farklı bir kategori seçin veya tüm ürünleri görüntüleyin.</p>
                    <a href="menu.php" class="btn btn-primary">Tüm Ürünleri Gör</a>
                </div>
            <?php else: ?>
                <?php 
                $current_category = '';
                foreach($products as $product): 
                    if($product['category'] !== $current_category):
                        $current_category = $product['category'];
                ?>
                    <div class="category-section">
                        <h2 class="category-title"><?php echo htmlspecialchars($current_category); ?></h2>
                        <div class="products-grid">
                <?php endif; ?>
                            <div class="menu-product-card">
                                <div class="product-image">
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <div class="product-overlay">
                                        <button class="btn btn-small view-details" data-product-id="<?php echo $product['id']; ?>">
                                            Detayları Gör
                                        </button>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                    <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                                    <div class="product-price">₺<?php echo number_format($product['price'], 2); ?></div>
                                </div>
                            </div>
                <?php 
                    // Eğer bir sonraki ürün farklı kategorideyse veya son ürünse kategoriyi kapat
                    $next_product = next($products);
                    prev($products); // Pointer'ı geri al
                    if(!$next_product || $next_product['category'] !== $current_category):
                ?>
                        </div>
                    </div>
                <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- QR Menu CTA -->
    <section class="qr-cta">
        <div class="container">
            <div class="qr-cta-content">
                <div class="qr-cta-text">
                    <h2>Mobil Menü Deneyimi</h2>
                    <p>QR kodumuzu tarayarak menümüzü telefonunuzda görüntüleyebilir, siparişlerinizi kolayca verebilirsiniz.</p>
                    <a href="qr-menu.php" class="btn btn-primary">
                        <i class="fas fa-qrcode"></i>
                        QR Menü Oluştur
                    </a>
                </div>
                <div class="qr-cta-image">
                    <img src="https://images.unsplash.com/photo-1607082349566-187342175e2f?w=500&h=400&fit=crop" alt="QR Menü">
                </div>
            </div>
        </div>
    </section>

    <!-- Product Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div id="modalContent"></div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Lezzetin Sanatla Buluştuğu Yer</h3>
                    <p>Tatlıya dair her şey burada. Geleneksel lezzetleri modern tekniklerle harmanlayarak, unutulmaz tatlar sunuyoruz.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Hızlı Linkler</h4>
                    <ul>
                        <li><a href="index.php">Ana Sayfa</a></li>
                        <li><a href="menu.php">Menü</a></li>
                        <li><a href="qr-menu.php">QR Menü</a></li>
                        <li><a href="index.php#contact">İletişim</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Kategoriler</h4>
                    <ul>
                        <li><a href="menu.php?category=Pastalar">Pastalar</a></li>
                        <li><a href="menu.php?category=Kurabiyeler">Kurabiyeler</a></li>
                        <li><a href="menu.php?category=İçecekler">İçecekler</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>İletişim Bilgileri</h4>
                    <p><i class="fas fa-map-marker-alt"></i> Lezzet Sokak No: 123, Kadıköy</p>
                    <p><i class="fas fa-phone"></i> +90 216 123 45 67</p>
                    <p><i class="fas fa-envelope"></i> info@pastane.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Lezzetin Sanatla Buluştuğu Yer. Tüm hakları saklıdır.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
