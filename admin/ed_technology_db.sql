-- Création de la base de données
CREATE DATABASE IF NOT EXISTS ed_technology_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ed_technology_db;

-- 1. Table des Administrateurs (Profil)
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL, -- Stocker des mots de passe hachés
    photo_url VARCHAR(255) DEFAULT 'admin_default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table des Services
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Table des Vidéos (Galerie)
CREATE TABLE IF NOT EXISTS videos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform ENUM('youtube', 'tiktok', 'facebook') NOT NULL,
    video_url VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Table des Annonces & Promotions
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    flyer_url VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE, -- Pour pouvoir masquer une annonce sans la supprimer
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Table de l'Équipe
CREATE TABLE IF NOT EXISTS team_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    role VARCHAR(100) NOT NULL,
    photo_url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Table des Messages Clients (Leads)
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    client_email VARCHAR(100) NOT NULL,
    subject VARCHAR(150),
    content TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE, -- Pour marquer les messages comme lus/non-lus
    received_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. Table des Statistiques (Simplifiée pour le graphique)
CREATE TABLE IF NOT EXISTS site_stats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stat_date DATE UNIQUE,
    visit_count INT DEFAULT 0,
    interaction_count INT DEFAULT 0
);

-- Insertion d'un admin par défaut (Le mot de passe devra être haché en PHP avec password_hash)
INSERT INTO admin_users (username, password) VALUES ('admin', '$2y$10$2kY3/kYo8pXGcrLNytACWuQpNDE6jPXCbVVoDZ0eRYhwqKHFc/1WO');