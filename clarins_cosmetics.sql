-- Create Database
CREATE DATABASE IF NOT EXISTS clarins_cosmetics;
USE clarins_cosmetics;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    dob DATE NULL,
    gender BOOLEAN DEFAULT 0,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20) NULL,
    role INT DEFAULT 1 COMMENT '0=admin, 1=user',
    status INT DEFAULT 2 COMMENT '0=disabled, 1=active, 2=pending',
    password VARCHAR(255) NULL,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    logged_in TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    status BOOLEAN DEFAULT 1,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Brands Table
CREATE TABLE IF NOT EXISTS brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    status BOOLEAN DEFAULT 1,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category_id INT NOT NULL,
    brand_id INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock_quantity INT DEFAULT 0,
    description LONGTEXT NULL,
    image_url VARCHAR(255) NULL,
    sold INT DEFAULT 0,
    status INT DEFAULT 1,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending' COMMENT 'pending, processing, shipped, delivered, cancelled',
    shipping_address VARCHAR(255) NOT NULL,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order Products Table
CREATE TABLE IF NOT EXISTS order_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT DEFAULT 5 COMMENT '1-5 stars',
    comment LONGTEXT NULL,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Payments Table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NULL,
    status VARCHAR(50) DEFAULT 'pending' COMMENT 'pending, completed, failed',
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact Us Table
CREATE TABLE IF NOT EXISTS contact_us (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message LONGTEXT NOT NULL,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample admin user
INSERT INTO users (name, email, password, role, status, create_at, update_at, logged_in) 
VALUES ('Admin', 'admin@clarins.com', SHA2('admin123', 256), 0, 1, NOW(), NOW(), NOW());

-- Insert sample categories
INSERT INTO categories (name, status) VALUES
('Face', 1),
('Body', 1),
('Makeup', 1),
('Men', 1);

-- Insert sample brands
INSERT INTO brands (name, status) VALUES
('Clarins', 1),
('Premium', 1),
('Luxury', 1);

-- Insert sample products - FACE CATEGORY
INSERT INTO products (name, category_id, brand_id, price, stock_quantity, description, image_url, sold, status) VALUES
('Hydrating Face Cream', 1, 1, 450000, 50, 'Kem dưỡng ẩm chuyên sâu cho da mặt', 'face-cream-1.jpg', 0, 1),
('Anti-Aging Serum', 1, 1, 350000, 30, 'Serum chống lão hóa cao cấp', 'face-serum-1.jpg', 0, 1),
('Facial Cleanser Gel', 1, 2, 250000, 60, 'Gel rửa mặt làm sạch sâu', 'face-cleanser-1.jpg', 0, 1),
('Brightening Mask', 1, 3, 520000, 25, 'Mặt nạ làm sáng da tiêu chuẩn', 'face-mask-1.jpg', 0, 1),

-- Insert sample products - BODY CATEGORY
('Body Lotion Moisturizer', 2, 1, 320000, 45, 'Lotion dưỡng thể mềm mịn', 'body-lotion-1.jpg', 0, 1),
('Exfoliating Body Scrub', 2, 2, 280000, 40, 'Tẩy da chết toàn thân', 'body-scrub-1.jpg', 0, 1),
('Body Butter Rich', 2, 3, 380000, 35, 'Bơ dưỡng thể siêu mềm mịn', 'body-butter-1.jpg', 0, 1),

-- Insert sample products - MAKEUP CATEGORY
('Foundation Liquid', 3, 1, 420000, 50, 'Nước ngoài da mịn màng tự nhiên', 'makeup-foundation-1.jpg', 0, 1),
('Lipstick Matte', 3, 2, 180000, 80, 'Son lì màu sắc bền lâu', 'makeup-lipstick-1.jpg', 0, 1),
('Eyeshadow Palette', 3, 3, 320000, 30, 'Bảng phấn mắt 12 màu chuyên nghiệp', 'makeup-eyeshadow-1.jpg', 0, 1),
('Mascara Waterproof', 3, 1, 250000, 60, 'Mascara chống nước siêu dài', 'makeup-mascara-1.jpg', 0, 1),

-- Insert sample products - MEN CATEGORY
('Men Face Gel', 4, 1, 290000, 55, 'Gel rửa mặt cho nam', 'men-face-gel-1.jpg', 0, 1),
('Men Aftershave', 4, 2, 350000, 40, 'Nước hoa sau cạo tấy', 'men-aftershave-1.jpg', 0, 1),
('Men Anti-Wrinkle Cream', 4, 3, 400000, 30, 'Kem chống nhăn cho nam', 'men-antiage-1.jpg', 0, 1);

-- Create indexes for better performance
CREATE INDEX idx_user_email ON users(email);
CREATE INDEX idx_product_category ON products(category_id);
CREATE INDEX idx_product_brand ON products(brand_id);
CREATE INDEX idx_order_user ON orders(user_id);
CREATE INDEX idx_orderproduct_order ON order_products(order_id);
CREATE INDEX idx_review_product ON reviews(product_id);
