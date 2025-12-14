CREATE DATABASE IF NOT EXISTS koleksi_sepatu;
USE koleksi_sepatu;

CREATE TABLE shoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    type VARCHAR(50) NOT NULL,
    size VARCHAR(10) NOT NULL,
    color VARCHAR(50) NOT NULL,
    purchase_date DATE,
    price DECIMAL(10, 2),
    condition_status ENUM('bersih', 'kotor') DEFAULT 'bersih',
    wash_status ENUM('sudah dicuci', 'belum dicuci') DEFAULT 'sudah dicuci',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO shoes (name, brand, type, size, color, purchase_date, price, condition_status, wash_status, notes) VALUES
('Air Max 2024', 'Nike', 'Sepatu Lari', '42', 'Hitam Putih', '2024-01-15', 1500000, 'bersih', 'sudah dicuci', 'Sepatu favorit untuk lari pagi'),
('Predator Edge', 'Adidas', 'Sepatu Bola', '43', 'Merah Hitam', '2024-02-10', 1800000, 'kotor', 'belum dicuci', 'Dipakai latihan kemarin'),
('Chuck Taylor', 'Converse', 'Sneakers', '40', 'Putih', '2023-12-05', 650000, 'bersih', 'sudah dicuci', 'Casual daily'),
('Go Walk 6', 'Skechers', 'Sepatu Casual', '41', 'Abu-abu', '2024-03-01', 850000, 'bersih', 'sudah dicuci', 'Nyaman untuk jalan'),
('Suede Classic', 'Puma', 'Sneakers', '42', 'Biru Navy', '2023-11-20', 950000, 'kotor', 'belum dicuci', 'Perlu dibersihkan');