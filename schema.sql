CREATE DATABASE IF NOT EXISTS sipt CHARACTER SET utf8mb4;
USE sipt;
DROP TABLE IF EXISTS order_items, orders, products, categories, users;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(30) NOT NULL UNIQUE, password_hash CHAR(64) NOT NULL, role ENUM('admin','kasir') NOT NULL DEFAULT 'kasir');
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50) NOT NULL UNIQUE);
CREATE TABLE products(
 id INT AUTO_INCREMENT PRIMARY KEY, code VARCHAR(20) NOT NULL UNIQUE, name VARCHAR(100) NOT NULL,
 category_id INT NOT NULL, price DECIMAL(12,2) NOT NULL CHECK (price>=0), stock INT NOT NULL DEFAULT 0 CHECK (stock>=0),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT);
CREATE TABLE orders(id INT AUTO_INCREMENT PRIMARY KEY, customer VARCHAR(80) NOT NULL, total DECIMAL(14,2) NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE order_items(
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NOT NULL,
 qty INT NOT NULL CHECK (qty>0), subtotal DECIMAL(14,2) NOT NULL,
 FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
 FOREIGN KEY (product_id) REFERENCES products(id));
INSERT INTO users(username,password_hash,role) VALUES ('admin',SHA2('admin123',256),'admin'),('kasir',SHA2('kasir123',256),'kasir');
INSERT INTO categories(name) VALUES ('Elektronik'),('ATK'),('Makanan'),('Pakaian');
INSERT INTO products(code,name,category_id,price,stock) VALUES
('EL001','Mouse Wireless',1,85000,30),('EL002','Keyboard Mekanik',1,350000,12),('EL003','Flashdisk 32GB',1,60000,50),
('AT001','Buku Tulis',2,5000,200),('AT002','Pulpen Gel',2,4000,150),('AT003','Penggaris 30cm',2,3000,3),
('MK001','Kopi Sachet',3,2500,300),('MK002','Mie Instan',3,3500,4),('MK003','Biskuit',3,9000,80),
('PK001','Kaos Polos',4,55000,40),('PK002','Kemeja Putih',4,120000,15),('PK003','Topi',4,30000,25);
