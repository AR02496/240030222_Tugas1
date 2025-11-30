CREATE DATABASE IF NOT EXISTS crud_produk_db;
USE crud_produk_db;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('Elektronik', 'Pakaian', 'Makanan', 'Lainnya') NOT NULL,
    price DECIMAL(10,2) NOT NULL CHECK(price >= 0),
    stock INT NOT NULL CHECK(stock >= 0),
    image_path VARCHAR(255),
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active'
);