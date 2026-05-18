CREATE DATABASE IF NOT EXISTS puma_store;
USE puma_store;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_admin INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

INSERT IGNORE INTO products(name, price, image, category) VALUES
('Puma RS-X', 4999, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500', 'Sneakers'),
('Puma Velocity', 3999, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=500', 'Running'),
('Puma Hoodie', 2499, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500', 'Sportswear'),
('Puma T-Shirt', 1299, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500', 'Apparel'),
('Puma Shoes', 5499, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500', 'Footwear');

INSERT IGNORE INTO users(username, email, password, is_admin) VALUES
('admin', 'admin@puma.com', 'admin123', 1),
('john', 'john@example.com', 'pass123', 0),
('jane', 'jane@example.com', 'pass123', 0);

