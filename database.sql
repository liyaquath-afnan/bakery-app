-- Brownie Shop Database Schema
CREATE DATABASE IF NOT EXISTS brownie_shop;
USE brownie_shop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('seller', 'buyer') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS brownies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    buyer_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    brownie_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (brownie_id) REFERENCES brownies(id) ON DELETE CASCADE
);

-- Sample seller and brownies (password: 'password123')
INSERT INTO users (name, email, password, role) VALUES
('Betty Baker', 'betty@brownies.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'seller'),
('John Buyer', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer');

INSERT INTO brownies (seller_id, name, description, price, stock, image_url) VALUES
(1, 'Classic Chocolate Fudge', 'Rich, dense fudge brownie made with premium dark chocolate.', 3.99, 50, ''),
(1, 'Salted Caramel Swirl', 'Gooey caramel ribbons through a buttery brownie base with a sea salt finish.', 4.50, 30, ''),
(1, 'Walnut Crunch', 'Traditional brownie loaded with toasted California walnuts.', 4.25, 40, ''),
(1, 'Triple Chocolate', 'Dark, milk and white chocolate chips folded into an ultra-fudgy base.', 5.00, 25, '');
