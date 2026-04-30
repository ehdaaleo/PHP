-- Day 4 Lab - Users Table
-- Create database if not exists
CREATE DATABASE IF NOT EXISTS users;
USE users;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    gender ENUM('male', 'female') NOT NULL,
    skills VARCHAR(255) NOT NULL,
    country VARCHAR(100) NOT NULL,
    birth_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data (optional)
INSERT INTO users (name, email, password, phone, address, gender, skills, country, birth_date) VALUES
('Ahmed Mohamed', 'ahmed@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0101234567', '123 Cairo Street', 'male', 'PHP,JavaScript', 'Egypt', '1990-05-15'),
('Sara Ali', 'sara@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0109876543', '456 Alexandria Avenue', 'female', 'Python,Java', 'Egypt', '1992-08-20');