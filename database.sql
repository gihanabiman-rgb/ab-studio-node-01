-- ==========================================
-- AB Studio Database Schema
-- Complete SQL for creating all required tables
-- ==========================================

-- Create database (uncomment if needed)
-- CREATE DATABASE IF NOT EXISTS abstudio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE abstudio_db;

-- ==========================================
-- USERS TABLE
-- Stores registered users and admin accounts
-- ==========================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('customer', 'admin') DEFAULT 'customer',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- ORDERS TABLE
-- Stores customer orders
-- ==========================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(20) NOT NULL UNIQUE,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    service VARCHAR(100) NOT NULL,
    design_size VARCHAR(50),
    design_details TEXT,
    print_mood VARCHAR(50),
    file_format VARCHAR(20),
    delivery_method VARCHAR(50),
    price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    payment_method VARCHAR(50),
    status ENUM('Pending', 'Designing', 'Review', 'Completed', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_order_id (order_id),
    INDEX idx_status (status),
    INDEX idx_email (email),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- PAYMENTS TABLE
-- Stores payment records
-- ==========================================
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payment_id VARCHAR(20) NOT NULL UNIQUE,
    order_id VARCHAR(20) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    method VARCHAR(50) NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    receipt_url VARCHAR(500),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    approved_at TIMESTAMP NULL,
    approved_by INT,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_order_id (order_id),
    INDEX idx_status (status),
    INDEX idx_payment_id (payment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- RECEIPTS TABLE
-- Stores payment receipt uploads
-- ==========================================
CREATE TABLE IF NOT EXISTS receipts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    receipt_id VARCHAR(20) NOT NULL UNIQUE,
    order_id VARCHAR(20) NOT NULL,
    payment_id VARCHAR(20),
    original_filename VARCHAR(255) NOT NULL,
    stored_filename VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT,
    file_type VARCHAR(50),
    uploaded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_order_id (order_id),
    INDEX idx_payment_id (payment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- PORTFOLIO TABLE
-- Stores portfolio items for display
-- ==========================================
CREATE TABLE IF NOT EXISTS portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    portfolio_id VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    category ENUM('logo', 'social', 'print', 'web', 'other') DEFAULT 'other',
    image_url VARCHAR(500) NOT NULL,
    thumbnail_url VARCHAR(500),
    file_path VARCHAR(500),
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_category (category),
    INDEX idx_is_active (is_active),
    INDEX idx_display_order (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- ADMIN ACTIVITY LOG
-- Tracks admin actions for security
-- ==========================================
CREATE TABLE IF NOT EXISTS admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- SESSIONS TABLE (optional, for persistent sessions)
-- ==========================================
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(128) PRIMARY KEY,
    user_id INT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_last_activity (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- INSERT DEFAULT ADMIN USER
-- Default credentials: admin@abstudio.lk / admin123
-- IMPORTANT: Change password after first login!
-- ==========================================
INSERT INTO users (full_name, email, password_hash, phone, role, is_active) VALUES 
('System Administrator', 'admin@abstudio.lk', '$2y$10$QpMlrSy9vMWgnYZgA2N8q.0w1URpq94R64DgTHNv.NfmT7.fleP9W', '0766885161', 'admin', 1);
-- Password hash above is for 'admin123' - CHANGE IMMEDIATELY!

-- ==========================================
-- INSERT SAMPLE PORTFOLIO ITEMS
-- ==========================================
INSERT INTO portfolio (portfolio_id, title, description, category, image_url, display_order, is_active) VALUES
('PORT-001', 'Modern Logo Design', 'Professional logo design for tech company', 'logo', 'https://images.unsplash.com/photo-1626785774573-4b799315345d?w=500', 1, 1),
('PORT-002', 'Social Media Campaign', 'Instagram post series for fashion brand', 'social', 'https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=500', 2, 1),
('PORT-003', 'Business Flyer', 'A4 promotional flyer design', 'print', 'https://images.unsplash.com/photo-1586717791821-3f44a563dc4c?w=500', 3, 1),
('PORT-004', 'E-commerce Website', 'Modern web design for online store', 'web', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=500', 4, 1);
