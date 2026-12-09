-- Yêu cầu 1: tạo CSDL, 2 bảng và dữ liệu mẫu
-- Lưu ý: chạy lại file này sẽ XÓA và tạo lại bảng products, categories trong shop_db
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150)  NOT NULL,
    price       DECIMAL(12,0) NOT NULL DEFAULT 0,
    quantity    INT           NOT NULL DEFAULT 0,
    category_id INT           NOT NULL,
    CONSTRAINT fk_products_categories
        FOREIGN KEY (category_id) REFERENCES categories (id)
) ENGINE=InnoDB;

INSERT INTO categories (id, name) VALUES
    (1, 'Điện thoại'),
    (2, 'Laptop'),
    (3, 'Phụ kiện');

INSERT INTO products (name, price, quantity, category_id) VALUES
    ('iPhone 15',          19990000, 10, 1),
    ('Samsung Galaxy S24', 17990000,  8, 1),
    ('Dell Inspiron 15',   15500000,  5, 2),
    ('MacBook Air M2',     24990000,  4, 2),
    ('Tai nghe Bluetooth',   450000, 30, 3),
    ('Chuột không dây',      250000, 50, 3);
