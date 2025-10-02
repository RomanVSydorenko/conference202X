-- Створення бази даних
CREATE DATABASE IF NOT EXISTS conference202x CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE conference202x;

-- Таблиця користувачів
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    workplace VARCHAR(255) NOT NULL,
    roles SET('admin', 'organizer', 'reviewer', 'user') NOT NULL DEFAULT 'user',
    is_active TINYINT(1) DEFAULT 1,
    reset_token VARCHAR(255) NULL,
    reset_expires DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Таблиця конференцій
CREATE TABLE IF NOT EXISTS conferences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    organizer_email VARCHAR(255) NOT NULL,
    status ENUM('draft', 'active', 'completed', 'cancelled') NOT NULL DEFAULT 'draft',
    visibility ENUM('public', 'hidden') NOT NULL DEFAULT 'hidden',
    description TEXT,
    start_date DATETIME NULL,
    end_date DATETIME NULL,
    location VARCHAR(255),
    max_participants INT DEFAULT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_organizer_email (organizer_email),
    INDEX idx_status (status),
    INDEX idx_visibility (visibility)
);

-- Таблиця сесій користувачів
CREATE TABLE IF NOT EXISTS user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_session_token (session_token),
    INDEX idx_user_id (user_id)
);

-- Вставка тестових даних
-- Адміністратор за замовчуванням (пароль: admin123)
INSERT INTO users (first_name, last_name, email, password, workplace, roles) VALUES 
('Роман', 'Сидоренко', 'admin@conference.com', '$2y$12$lWEydbD2BUQAciCTGAZnWeYK6hNxMHqEmgDlKMF9kCZyhv413.Yvu', 'LPNU', 'admin,user');

-- Тестовий організатор (пароль: admin123)
INSERT INTO users (first_name, last_name, email, password, workplace, roles) VALUES 
('Іван', 'Петренко', 'organizer@conference.com', '$2y$12$lWEydbD2BUQAciCTGAZnWeYK6hNxMHqEmgDlKMF9kCZyhv413.Yvu', 'КПІ', 'organizer,user');

-- Тестова конференція
INSERT INTO conferences (title, organizer_email, status, visibility, description, created_by) VALUES 
('Міжнародна конференція з IT технологій 2025', 'organizer@conference.com', 'draft', 'hidden', 'Конференція присвячена новітнім технологіям в IT сфері', 2);