-- SWORAM Database Schema
CREATE DATABASE IF NOT EXISTS sworam_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sworam_db;

-- Admins
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: Admin@123)
INSERT INTO admins (username, password, email) VALUES
('admin', '$2y$10$hNMiyQ7QNRo9dIo5bjiQDuhL2v4SKQP21W.Owt/F2bqo.dUvGcjyi', 'admin@sworam.org')
ON DUPLICATE KEY UPDATE username=username;

-- Site Settings
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'SWORAM'),
('site_tagline', 'Southwest Washington and Oregon Association of Malayalies'),
('logo', ''),
('footer_text', '© 2025 SWORAM. All Rights Reserved.'),
('contact_email', 'info@sworam.org'),
('contact_phone', '+1 (503) 000-0000'),
('contact_address', 'Southwest Washington & Oregon, USA'),
('social_facebook', 'https://facebook.com/sworam'),
('social_instagram', 'https://instagram.com/sworam'),
('social_youtube', 'https://youtube.com/sworam'),
('social_whatsapp', ''),
('hero_title', 'Celebrating Our Kerala Heritage'),
('hero_subtitle', 'Uniting the Malayali Community of Southwest Washington & Oregon'),
('hero_btn_text', 'Explore Events'),
('map_embed', ''),
('seo_title', 'SWORAM - Southwest Washington and Oregon Association of Malayalies'),
('seo_description', 'Connecting and celebrating the Malayali community in Southwest Washington and Oregon.')
ON DUPLICATE KEY UPDATE setting_key=setting_key;

-- Events
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATE,
    event_time VARCHAR(50),
    venue VARCHAR(255),
    banner_image VARCHAR(255),
    ticket_url VARCHAR(500),
    ticket_enabled TINYINT(1) DEFAULT 0,
    is_featured TINYINT(1) DEFAULT 0,
    status ENUM('upcoming','past') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- News
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255),
    description TEXT,
    featured_image VARCHAR(255),
    publish_date DATE,
    status ENUM('published','draft') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Activities
CREATE TABLE IF NOT EXISTS activities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    sort_order INT DEFAULT 0,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Members
CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    designation VARCHAR(255),
    photo VARCHAR(255),
    short_bio TEXT,
    sort_order INT DEFAULT 0,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Gallery
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    image VARCHAR(255) NOT NULL,
    album VARCHAR(100) DEFAULT 'General',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products (Shop)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2),
    image VARCHAR(255),
    buy_url VARCHAR(500),
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact Messages
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Pages (About, Privacy, Terms)
CREATE TABLE IF NOT EXISTS pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_key VARCHAR(100) NOT NULL UNIQUE,
    title VARCHAR(255),
    content LONGTEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO pages (page_key, title, content) VALUES
('about', 'About SWORAM', '<h2>About SWORAM</h2><p>The Southwest Washington and Oregon Association of Malayalies (SWORAM) is a vibrant community organization dedicated to preserving and celebrating the rich cultural heritage of Kerala.</p>'),
('mission', 'Mission & Vision', '<h2>Our Mission</h2><p>To foster unity, cultural preservation, and community development among Malayalis in Southwest Washington and Oregon.</p><h2>Our Vision</h2><p>A thriving, connected Malayali community that celebrates its heritage while embracing the diversity of the Pacific Northwest.</p>'),
('history', 'Our History', '<h2>Our History</h2><p>SWORAM was founded by a group of passionate Malayali families who settled in the Pacific Northwest and felt the need to create a community that could celebrate their heritage together.</p>'),
('privacy', 'Privacy Statement', '<h2>Privacy Statement</h2><p>Your privacy is important to us. This Privacy Statement explains how SWORAM collects, uses, and protects your information.</p>'),
('terms', 'Terms of Use', '<h2>Terms of Use</h2><p>By using this website, you agree to these Terms of Use. Please read them carefully.</p>')
ON DUPLICATE KEY UPDATE page_key=page_key;
