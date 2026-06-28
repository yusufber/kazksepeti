CREATE DATABASE IF NOT EXISTS kaziksepeti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kaziksepeti;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    price_tr DECIMAL(10, 2) NOT NULL,
    price_world DECIMAL(10, 2) NOT NULL,
    link_tr TEXT NOT NULL,
    link_world TEXT NOT NULL,
    category VARCHAR(100) NOT NULL,
    image_url VARCHAR(255),
    note TEXT,
    email VARCHAR(255),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin User (username: admin, password: password)
-- Password hash generated using password_hash('password', PASSWORD_DEFAULT)
INSERT INTO admins (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
