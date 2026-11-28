CREATE DATABASE IF NOT EXISTS tp_secu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp_secu;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Comptes de test initiaux (mots de passe en clair pour la première partie du TP).
INSERT INTO users (login, password) VALUES
('admin', 'secret123'),
('Ahmed', 'IAP2026');
