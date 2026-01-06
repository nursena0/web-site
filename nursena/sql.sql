-- 1. Önce temizlik: Varsa eskiyi sil, yenisini oluştur.
DROP DATABASE IF EXISTS pasta_dunyasi;
CREATE DATABASE pasta_dunyasi;

-- 2. Mekana giriş yapıyoruz (İşte bu komut o hatayı çözer!)
USE pasta_dunyasi;

-- 3. Kullanıcılar Tablosu
CREATE TABLE kullanicilar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) DEFAULT 'user' -- 'admin' veya 'user'
);

-- 4. Ürünler (Pastalar) Tablosu
CREATE TABLE urunler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad VARCHAR(100) NOT NULL,
    aciklama TEXT,
    fiyat DECIMAL(10, 2) NOT NULL,
    resim VARCHAR(255) -- Resim linki
);

-- 5. Siparişler Tablosu
CREATE TABLE siparisler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    urun_ad VARCHAR(100) NOT NULL,
    fiyat DECIMAL(10, 2) NOT NULL,
    adres TEXT NOT NULL,
    tarih TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES kullanicilar(id) ON DELETE CASCADE
);

-- 6. Örnek Veriler (Admin ve Müşteri)
-- Admin: admin@pasta.com / 123
-- Müşteri: musteri@gmail.com / 123
INSERT INTO kullanicilar (username, email, password, rol) VALUES 
('Usta_Firin', 'admin@pasta.com', '123', 'admin'),
('Tatli_Krizi', 'musteri@gmail.com', '123', 'user');

-- 7. Birkaç Pasta Atalım Vitrine
INSERT INTO urunler (ad, aciklama, fiyat, resim) VALUES 
('Gold Çikolatalı', 'Altın tozu serpilmiş yoğun çikolata.', 250.00, 'https://images.pexels.com/photos/291528/pexels-photo-291528.jpeg?auto=compress&cs=tinysrgb&w=600'),
('Orman Meyveli', 'Taze dağ meyveleri ile hafif lezzet.', 180.00, 'https://images.pexels.com/photos/140831/pexels-photo-140831.jpeg?auto=compress&cs=tinysrgb&w=600');