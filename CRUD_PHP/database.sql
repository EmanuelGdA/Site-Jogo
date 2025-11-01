-- database.sql
CREATE DATABASE IF NOT EXISTS gameverse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gameverse;

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS games (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) DEFAULT 0,
  category_id INT,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Inserts de exemplo
INSERT INTO categories (name) VALUES ('Ação'), ('RPG'), ('Esportes'), ('Indie'), ('Estratégia');
INSERT INTO games (name, description, price, category_id) VALUES
('Cyberpunk 2077','RPG futurista.','199.00',1),
('The Witcher 3','RPG épico da CD Projekt.','120.00',2),
('FIFA 21','Simulador de futebol.','89.90',3);
