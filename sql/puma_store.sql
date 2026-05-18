CREATE DATABASE IF NOT EXISTS puma_store;
USE puma_store;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100)
);

CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200),
    price DECIMAL(10,2),
    image VARCHAR(255),
    category VARCHAR(100)
);

INSERT INTO products(name, price, image, category)
VALUES
('Puma RS-X', 4999, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff', 'Sneakers'),
('Puma Velocity', 3999, 'https://images.unsplash.com/photo-1549298916-b41d501d3772', 'Running'),
('Puma Hoodie', 2499, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab', 'Sportswear');

