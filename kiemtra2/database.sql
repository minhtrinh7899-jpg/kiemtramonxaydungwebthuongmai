CREATE DATABASE IF NOT EXISTS shop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE shop_db;

DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;

CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    quantity INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(150) NOT NULL,
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO products (name, price, quantity) VALUES
('Bàn phím cơ', 650000, 15),
('Chuột không dây', 320000, 25),
('Tai nghe Bluetooth', 890000, 10),
('USB 64GB', 180000, 30),
('Màn hình 24 inch', 3200000, 8),
('Webcam Full HD', 750000, 12),
('Loa vi tính', 550000, 18),
('Ổ cứng SSD 512GB', 1250000, 14),
('RAM máy tính 8GB', 620000, 20),
('Laptop văn phòng', 12500000, 5),
('Chuột gaming', 480000, 16),
('Bàn di chuột', 120000, 40),
('Tai nghe có dây', 250000, 22),
('Microphone USB', 950000, 7),
('Giá đỡ laptop', 290000, 19);
