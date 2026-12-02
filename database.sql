CREATE DATABASE IF NOT EXISTS tp_securite CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tp_securite;

DROP TABLE IF EXISTS utilisateurs;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role VARCHAR(20) DEFAULT 'user'
) ENGINE=InnoDB;

-- Données initiales
INSERT INTO utilisateurs (username, password, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@iut-caen.fr', 'administrateur'),
('etudiant', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant@iut-caen.fr', 'user'),
('prof', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'prof@iut-caen.fr', 'moderateur');