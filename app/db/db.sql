-- Create database
CREATE DATABASE IF NOT EXISTS art_exhibition
  CHARACTER SET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;
USE art_exhibition;

-- Users table: buyers, artists, admins
CREATE TABLE IF NOT EXISTS users (
  national_id VARCHAR(20) PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  _password VARCHAR(255) NOT NULL, -- store hashed password
  phone VARCHAR(20),
  city VARCHAR(50),
  role ENUM('buyer','artist','admin') NOT NULL DEFAULT 'buyer',
  is_approved BOOLEAN NOT NULL DEFAULT FALSE -- whether admin approved this artist (for artists)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tags
CREATE TABLE IF NOT EXISTS tags (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Artworks
CREATE TABLE IF NOT EXISTS artworks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  artist_national_id VARCHAR(20) NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  initial_price DECIMAL(12,2) NOT NULL, -- minimum seller accepts
  image_url VARCHAR(255),
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending', -- admin must approve before visible
  start_time DATE NOT NULL,
  end_time DATE NOT NULL,
  category_id INT,
  winner_id VARCHAR(20) NULL, -- references users.national_id (winner buyer)
  CONSTRAINT fk_artwork_artist FOREIGN KEY (artist_national_id) REFERENCES users(national_id) ON DELETE CASCADE,
  CONSTRAINT fk_artwork_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  CONSTRAINT fk_artwork_winner FOREIGN KEY (winner_id) REFERENCES users(national_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Join table artwork <-> tag
CREATE TABLE IF NOT EXISTS artwork_tags (
  artwork_id INT NOT NULL,
  tag_id INT NOT NULL,
  PRIMARY KEY (artwork_id, tag_id),
  CONSTRAINT fk_at_artwork FOREIGN KEY (artwork_id) REFERENCES artworks(id) ON DELETE CASCADE,
  CONSTRAINT fk_at_tag FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bids
CREATE TABLE IF NOT EXISTS bids (
  id INT AUTO_INCREMENT PRIMARY KEY,
  buyer_id VARCHAR(20) NOT NULL,
  artwork_id INT NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  bid_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_bid_buyer FOREIGN KEY (buyer_id) REFERENCES users(national_id) ON DELETE CASCADE,
  CONSTRAINT fk_bid_artwork FOREIGN KEY (artwork_id) REFERENCES artworks(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;