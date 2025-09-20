-- Pastane Web Sitesi Veritabanı
-- MySQL veritabanı yapısı

CREATE DATABASE IF NOT EXISTS pastane_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE pastane_db;

-- Products tablosu
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Örnek ürün verileri
INSERT INTO products (name, description, price, category, image_url) VALUES
('Çikolatalı Fıstık Rüyası Pasta', 'Yoğun bitter çikolatanın Antep fıstığıyla buluştuğu, her lokmada eşsiz bir lezzet şöleni sunan pastamız. Özel çikolata sosu ve taze fıstık parçacıkları ile süslenmiştir.', 89.90, 'Pastalar', 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=800&h=600&fit=crop'),
('Vanilyalı Cheesecake', 'Krem peynir ve vanilyanın mükemmel uyumu. Hafif ve lezzetli, üzeri taze meyvelerle süslenmiş özel cheesecake tarifimiz.', 75.50, 'Pastalar', 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=800&h=600&fit=crop'),
('Çilekli Tiramisu', 'Geleneksel İtalyan tiramisunun çilekli versiyonu. Kahve aroması ve taze çileklerin buluştuğu nefis tatlı.', 65.00, 'Pastalar', 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=800&h=600&fit=crop'),
('Red Velvet Pasta', 'Kırmızı kadife pastanın zarif dokusu ve krem peynir sosunun mükemmel uyumu. Özel günlerin vazgeçilmez lezzeti.', 95.00, 'Pastalar', 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=800&h=600&fit=crop'),

('Çikolatalı Kurabiye', 'Çıtır dışı, yumuşak içi. Bitter çikolata parçacıkları ile hazırlanmış, sıcak sıcak servis edilen özel kurabiyelerimiz.', 12.50, 'Kurabiyeler', 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=800&h=600&fit=crop'),
('Vanilyalı Macaron', 'Fransız usulü macaronlar. Vanilya aromalı, renkli ve zarif görünümü ile hem göze hem damağa hitap eden lezzet.', 8.90, 'Kurabiyeler', 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=800&h=600&fit=crop'),
('Çilekli Kurabiye', 'Taze çilek parçacıkları ile hazırlanmış, pembe renkli özel kurabiyelerimiz. Çocukların favorisi.', 10.00, 'Kurabiyeler', 'https://images.unsplash.com/photo-1590086783191-a0694c7d1e6e?w=800&h=600&fit=crop'),
('Bademli Kurabiye', 'Kavrulmuş badem parçacıkları ile hazırlanmış, çıtır ve lezzetli kurabiyelerimiz.', 11.50, 'Kurabiyeler', 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=800&h=600&fit=crop'),

('Türk Kahvesi', 'Geleneksel Türk kahvesi. Özel harmanımız ile hazırlanmış, köpüklü ve aromalı.', 15.00, 'İçecekler', 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800&h=600&fit=crop'),
('Cappuccino', 'İtalyan usulü cappuccino. Süt köpüğü ve espresso\'nun mükemmel uyumu.', 18.50, 'İçecekler', 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=800&h=600&fit=crop'),
('Çilekli Smoothie', 'Taze çilek, yoğurt ve bal ile hazırlanmış, vitamin dolu smoothie.', 22.00, 'İçecekler', 'https://images.unsplash.com/photo-1553530666-ba11a7da3888?w=800&h=600&fit=crop'),
('Çikolatalı Milkshake', 'Kremalı çikolata ve vanilyalı dondurma ile hazırlanmış, soğuk ve lezzetli milkshake.', 25.00, 'İçecekler', 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=800&h=600&fit=crop');
