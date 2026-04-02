-- Create Database
CREATE DATABASE IF NOT EXISTS plankton CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE plankton;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('USER', 'ADMIN') DEFAULT 'USER',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Candidates Table
CREATE TABLE IF NOT EXISTS candidates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    age INT,
    city VARCHAR(100),
    essay TEXT,
    trajectory VARCHAR(255),
    authenticity VARCHAR(50),
    social_impact VARCHAR(255),
    score DECIMAL(3, 1),
    tag VARCHAR(100),
    xai JSON,
    status ENUM('pending', 'shortlisted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Seed Sample Data for Admin Panel
INSERT INTO users (full_name, email, password_hash, role) VALUES 
('Aizat Seitkali', 'admin@plankton.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN'); -- password: password

INSERT INTO candidates (name, city, age, score, trajectory, authenticity, social_impact, tag, essay, xai, status) VALUES
('Данияр Оспанов', 'Алматы', 21, 9.2, 'Exponential', '98%', 'High', 'High Potential', 'Мое эссе о будущем технологий в Казахстане...', '["Growth score: 0.92", "Social impact: High", "Authenticity: 98%"]', 'pending'),
('Алия Султанова', 'Астана', 22, 4.5, 'Stagnant', '12%', 'Low', 'GPT_RISK', 'Я хочу учиться в inVision U потому что это круто...', '["GPT pattern detected (0.88)", "Social impact: Low"]', 'pending');

