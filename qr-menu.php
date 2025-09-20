<?php
require_once 'config.php';
require_once 'functions.php';

$menu_url = getMenuUrl();
$qr_url = generateQRUrl($menu_url);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo getPageTitle('QR Menü'); ?></title>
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
                    <a href="menu.php" class="nav-link">Menü</a>
                </li>
                <li class="nav-item">
                    <a href="qr-menu.php" class="nav-link active">QR Menü</a>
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

    <!-- QR Menu Header -->
    <section class="qr-header">
        <div class="container">
            <div class="qr-header-content">
                <h1>QR Menü</h1>
                <p>Müşterilerinizin telefonlarıyla menümüzü kolayca görüntüleyebilmesi için QR kodumuzu kullanın</p>
            </div>
        </div>
    </section>

    <!-- QR Code Section -->
    <section class="qr-section">
        <div class="container">
            <div class="qr-content">
                <div class="qr-info">
                    <h2>Menü QR Kodunuz</h2>
                    <p>Bu QR kodu müşterilerinizin telefonlarıyla tarayarak menümüzü görüntüleyebilirler. QR kod, doğrudan menü sayfamıza yönlendirir.</p>
                    
                    <div class="qr-details">
                        <div class="detail-item">
                            <i class="fas fa-link"></i>
                            <div>
                                <h4>Menü URL'si</h4>
                                <p><?php echo $menu_url; ?></p>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-mobile-alt"></i>
                            <div>
                                <h4>Mobil Uyumlu</h4>
                                <p>Menümüz tüm cihazlarda mükemmel görünür</p>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-sync-alt"></i>
                            <div>
                                <h4>Güncel İçerik</h4>
                                <p>Menü değişiklikleri anında yansır</p>
                            </div>
                        </div>
                    </div>

                    <div class="qr-actions">
                        <button onclick="downloadQR()" class="btn btn-primary">
                            <i class="fas fa-download"></i>
                            QR Kodu İndir
                        </button>
                        <button onclick="printQR()" class="btn btn-secondary">
                            <i class="fas fa-print"></i>
                            QR Kodu Yazdır
                        </button>
                        <button onclick="shareQR()" class="btn btn-outline">
                            <i class="fas fa-share"></i>
                            QR Kodu Paylaş
                        </button>
                    </div>
                </div>

                <div class="qr-display">
                    <div class="qr-container">
                        <img src="<?php echo $qr_url; ?>" alt="Menü QR Kodu" id="qrImage">
                        <div class="qr-overlay">
                            <div class="qr-text">
                                <h3>Menümüzü Tarayın</h3>
                                <p>Telefonunuzun kamerasıyla bu kodu tarayın</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="qr-test">
                        <h4>QR Kodu Test Edin</h4>
                        <p>QR kodunuzun çalıştığından emin olmak için test edin:</p>
                        <a href="<?php echo $menu_url; ?>" target="_blank" class="btn btn-small">
                            <i class="fas fa-external-link-alt"></i>
                            Menüyü Aç
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Usage Instructions -->
    <section class="usage-instructions">
        <div class="container">
            <h2>QR Menü Kullanım Talimatları</h2>
            <div class="instructions-grid">
                <div class="instruction-card">
                    <div class="instruction-icon">
                        <i class="fas fa-print"></i>
                    </div>
                    <h3>1. QR Kodu Yazdırın</h3>
                    <p>QR kodunuzu yazdırın ve masalara yerleştirin. En az 10x10 cm boyutunda yazdırmanızı öneririz.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>2. Müşteriler Tarasın</h3>
                    <p>Müşteriler telefonlarının kamerasıyla QR kodu tarayarak menünüze erişebilir.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>3. Sipariş Verin</h3>
                    <p>Müşteriler menüyü inceleyip siparişlerini kolayca verebilir.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="qr-benefits">
        <div class="container">
            <h2>QR Menünün Avantajları</h2>
            <div class="benefits-grid">
                <div class="benefit-item">
                    <i class="fas fa-shield-alt"></i>
                    <h4>Hijyenik</h4>
                    <p>Fiziksel menü teması olmadan güvenli sipariş</p>
                </div>
                <div class="benefit-item">
                    <i class="fas fa-clock"></i>
                    <h4>Hızlı</h4>
                    <p>Anında menü erişimi ve sipariş süreci</p>
                </div>
                <div class="benefit-item">
                    <i class="fas fa-edit"></i>
                    <h4>Güncel</h4>
                    <p>Menü değişiklikleri anında yansır</p>
                </div>
                <div class="benefit-item">
                    <i class="fas fa-leaf"></i>
                    <h4>Çevre Dostu</h4>
                    <p>Kağıt tasarrufu ve çevre koruması</p>
                </div>
                <div class="benefit-item">
                    <i class="fas fa-mobile-alt"></i>
                    <h4>Mobil Uyumlu</h4>
                    <p>Tüm cihazlarda mükemmel görünüm</p>
                </div>
                <div class="benefit-item">
                    <i class="fas fa-chart-line"></i>
                    <h4>Verimli</h4>
                    <p>Personel iş yükü azalır, hizmet kalitesi artar</p>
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
    <script>
        // QR kod indirme fonksiyonu
        function downloadQR() {
            const qrImage = document.getElementById('qrImage');
            const link = document.createElement('a');
            link.download = 'pastane-menu-qr.png';
            link.href = qrImage.src;
            link.click();
        }

        // QR kod yazdırma fonksiyonu
        function printQR() {
            const qrImage = document.getElementById('qrImage');
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>QR Menü Yazdır</title>
                        <style>
                            body { 
                                text-align: center; 
                                font-family: Arial, sans-serif; 
                                padding: 20px;
                            }
                            .qr-container { 
                                margin: 20px 0; 
                            }
                            .qr-container img { 
                                max-width: 100%; 
                                height: auto; 
                            }
                            .instructions {
                                margin-top: 20px;
                                font-size: 14px;
                                color: #666;
                            }
                        </style>
                    </head>
                    <body>
                        <h2>Lezzetin Sanatla Buluştuğu Yer</h2>
                        <h3>QR Menü</h3>
                        <div class="qr-container">
                            <img src="${qrImage.src}" alt="QR Menü">
                        </div>
                        <div class="instructions">
                            <p>Telefonunuzun kamerasıyla bu kodu tarayarak menümüzü görüntüleyebilirsiniz.</p>
                            <p>En az 10x10 cm boyutunda yazdırmanızı öneririz.</p>
                        </div>
                    </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }

        // QR kod paylaşma fonksiyonu
        function shareQR() {
            if (navigator.share) {
                navigator.share({
                    title: 'Pastane QR Menü',
                    text: 'Lezzetin Sanatla Buluştuğu Yer - QR Menü',
                    url: '<?php echo $menu_url; ?>'
                });
            } else {
                // Fallback: URL'yi kopyala
                navigator.clipboard.writeText('<?php echo $menu_url; ?>').then(() => {
                    alert('Menü URL\'si panoya kopyalandı!');
                });
            }
        }
    </script>
</body>
</html>
