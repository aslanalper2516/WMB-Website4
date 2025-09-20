<?php
require_once 'config.php';
require_once 'functions.php';

// En çok satan ürünleri getir
$featured_products = getFeaturedProducts($pdo);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Ana Sayfa</title>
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
                    <a href="index.php" class="nav-link active">Ana Sayfa</a>
                </li>
                <li class="nav-item">
                    <a href="menu.php" class="nav-link">Menü</a>
                </li>
                <li class="nav-item">
                    <a href="qr-menu.php" class="nav-link">QR Menü</a>
                </li>
                <li class="nav-item">
                    <a href="#contact" class="nav-link">İletişim</a>
                </li>
            </ul>
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-video">
            <video autoplay muted loop>
                <source src="https://player.vimeo.com/external/371433846.sd.mp4?s=236da2f3c0fd273d2c6d9a064f3ae35579b2bbdf&profile_id=165&oauth2_token_id=57447761" type="video/mp4">
            </video>
            <div class="hero-overlay"></div>
        </div>
        <div class="hero-content">
            <h1 class="hero-title">Lezzetin Sanatla Buluştuğu Yer</h1>
            <p class="hero-subtitle">Tatlıya Dair Her Şey</p>
            <div class="hero-buttons">
                <a href="menu.php" class="btn btn-primary">Menüyü İncele</a>
                <a href="qr-menu.php" class="btn btn-secondary">QR Menü</a>
            </div>
        </div>
        <div class="scroll-indicator">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="featured-products">
        <div class="container">
            <div class="section-header">
                <h2>Öne Çıkan Lezzetlerimiz</h2>
                <p>En çok tercih edilen, özel tariflerimizle hazırlanmış lezzetler</p>
            </div>
            <div class="products-grid">
                <?php foreach($featured_products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="product-overlay">
                            <a href="menu.php" class="btn btn-small">Detayları Gör</a>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                        <div class="product-price">₺<?php echo number_format($product['price'], 2); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Hikayemiz</h2>
                    <p>2010 yılından beri, geleneksel lezzetleri modern tekniklerle harmanlayarak, her biri sanat eseri niteliğinde pastalar ve tatlılar üretiyoruz. Malzemelerimizi özenle seçer, her ürünümüzü sevgiyle hazırlarız.</p>
                    <p>Müşterilerimizin mutluluğu bizim en büyük motivasyonumuz. Her gün, daha iyisini yapmak için çalışıyor, lezzet dünyanıza yeni tatlar katıyoruz.</p>
                    <div class="about-stats">
                        <div class="stat">
                            <h3>500+</h3>
                            <p>Mutlu Müşteri</p>
                        </div>
                        <div class="stat">
                            <h3>50+</h3>
                            <p>Farklı Lezzet</p>
                        </div>
                        <div class="stat">
                            <h3>13</h3>
                            <p>Yıllık Deneyim</p>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600&h=400&fit=crop" alt="Pastane İç Mekan">
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="section-header">
                <h2>İletişim</h2>
                <p>Bizimle iletişime geçin, özel günleriniz için rezervasyon yapın</p>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Adres</h4>
                            <p>Lezzet Sokak No: 123<br>Kadıköy, İstanbul</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Telefon</h4>
                            <p>+90 216 123 45 67</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>E-posta</h4>
                            <p>info@pastane.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Çalışma Saatleri</h4>
                            <p>Pazartesi - Pazar<br>08:00 - 22:00</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <form>
                        <div class="form-group">
                            <input type="text" placeholder="Adınız" required>
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="E-posta Adresiniz" required>
                        </div>
                        <div class="form-group">
                            <input type="tel" placeholder="Telefon Numaranız">
                        </div>
                        <div class="form-group">
                            <textarea placeholder="Mesajınız" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Mesaj Gönder</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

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
                        <li><a href="#contact">İletişim</a></li>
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
