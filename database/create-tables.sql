-- =====================================================
-- NEW DAWN SPRINGS - DATABASE SCHEMA
-- Author: Joseph / Team Lead
-- Date: March 2026
-- Description: Complete database structure for New Dawn Springs e-commerce platform
-- =====================================================

-- Drop database if exists (for clean setup)
-- DROP DATABASE IF EXISTS new_dawn_springs;
-- CREATE DATABASE new_dawn_springs;
-- USE new_dawn_springs;

-- =====================================================
-- TABLE: users
-- Stores all registered customer accounts
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    address TEXT NOT NULL,
    contact VARCHAR(20) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    reg_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_reg_date (reg_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE: products
-- Stores all water bottle products
-- =====================================================
CREATE TABLE IF NOT EXISTS products (
    product_id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(100) NOT NULL,
    capacity VARCHAR(20) NOT NULL,
    price DECIMAL(10,2) NOT NULL CHECK (price > 0),
    impact_category ENUM('Education', 'Medical', 'Both') NOT NULL,
    impact_amount DECIMAL(10,2) NOT NULL CHECK (impact_amount >= 0),
    stock_quantity INT NOT NULL DEFAULT 0,
    description TEXT,
    image_path VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (impact_category),
    INDEX idx_price (price)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE: reviews
-- Stores customer product reviews
-- =====================================================
CREATE TABLE IF NOT EXISTS reviews (
    review_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NOT NULL,
    date_posted DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_updated DATETIME ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    INDEX idx_product (product_id),
    INDEX idx_user (user_id),
    INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE: purchases
-- Stores order headers
-- =====================================================
CREATE TABLE IF NOT EXISTS purchases (
    purchase_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    purchase_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_status ENUM('Pending', 'Completed', 'Failed', 'Simulated') DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_date (purchase_date),
    INDEX idx_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE: purchase_items
-- Stores individual items within a purchase
-- =====================================================
CREATE TABLE IF NOT EXISTS purchase_items (
    item_id INT PRIMARY KEY AUTO_INCREMENT,
    purchase_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL CHECK (quantity > 0),
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (purchase_id) REFERENCES purchases(purchase_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    INDEX idx_purchase (purchase_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE: impact_records
-- Tracks community contributions from purchases
-- =====================================================
CREATE TABLE IF NOT EXISTS impact_records (
    impact_id INT PRIMARY KEY AUTO_INCREMENT,
    purchase_id INT NOT NULL,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL CHECK (amount >= 0),
    fund_type ENUM('Education', 'Medical') NOT NULL,
    recorded_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (purchase_id) REFERENCES purchases(purchase_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_fund (fund_type),
    INDEX idx_date (recorded_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- VIEW: user_impact_summary
-- Shows total impact per user (for dashboard)
-- =====================================================
CREATE OR REPLACE VIEW user_impact_summary AS
SELECT 
    u.user_id,
    u.full_name,
    u.email,
    COALESCE(SUM(CASE WHEN ir.fund_type = 'Education' THEN ir.amount ELSE 0 END), 0) AS total_education,
    COALESCE(SUM(CASE WHEN ir.fund_type = 'Medical' THEN ir.amount ELSE 0 END), 0) AS total_medical,
    COALESCE(SUM(ir.amount), 0) AS total_impact,
    COUNT(DISTINCT p.purchase_id) AS total_orders
FROM users u
LEFT JOIN impact_records ir ON u.user_id = ir.user_id
LEFT JOIN purchases p ON u.user_id = p.user_id
GROUP BY u.user_id;

-- =====================================================
-- VIEW: product_rating_summary
-- Shows average rating per product
-- =====================================================
CREATE OR REPLACE VIEW product_rating_summary AS
SELECT 
    p.product_id,
    p.product_name,
    p.capacity,
    p.price,
    COALESCE(AVG(r.rating), 0) AS avg_rating,
    COUNT(r.review_id) AS review_count
FROM products p
LEFT JOIN reviews r ON p.product_id = r.product_id
GROUP BY p.product_id;

-- =====================================================
-- END OF SCHEMA
-- =====================================================