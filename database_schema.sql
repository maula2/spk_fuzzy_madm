-- Database schema for SPK Fuzzy MADM
-- Database name: spk_genteng

CREATE DATABASE IF NOT EXISTS spk_genteng;
USE spk_genteng;

-- Table for users
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user'
);

-- Table for criteria
CREATE TABLE IF NOT EXISTS kriteria (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_kriteria VARCHAR(100) NOT NULL,
    tipe ENUM('benefit', 'cost') NOT NULL,
    bobot DECIMAL(3,2) NOT NULL
);

-- Table for alternatives
CREATE TABLE IF NOT EXISTS alternatif (
    id_alternatif INT PRIMARY KEY AUTO_INCREMENT,
    nama_alternatif VARCHAR(100) NOT NULL,
    deskripsi TEXT
);

-- Table for fuzzy values
CREATE TABLE IF NOT EXISTS nilai_fuzzy (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_alternatif INT NOT NULL,
    id_kriteria INT NOT NULL,
    nilai_fuzzy DECIMAL(5,4) NOT NULL,
    FOREIGN KEY (id_alternatif) REFERENCES alternatif(id_alternatif),
    FOREIGN KEY (id_kriteria) REFERENCES kriteria(id)
);

-- Insert sample data for testing
INSERT INTO users (username, password, nama, role) VALUES
('admin', 'admin123', 'Administrator', 'admin');

INSERT INTO kriteria (nama_kriteria, tipe, bobot) VALUES
('Harga', 'cost', 0.3),
('Kualitas', 'benefit', 0.4),
('Layanan', 'benefit', 0.3);

INSERT INTO alternatif (nama_alternatif, deskripsi) VALUES
('Strategi A', 'Strategi peningkatan penjualan dengan fokus pada harga'),
('Strategi B', 'Strategi peningkatan penjualan dengan fokus pada kualitas'),
('Strategi C', 'Strategi peningkatan penjualan dengan fokus pada layanan');

INSERT INTO nilai_fuzzy (id_alternatif, id_kriteria, nilai_fuzzy) VALUES
(1, 1, 0.7), (1, 2, 0.8), (1, 3, 0.6),
(2, 1, 0.6), (2, 2, 0.9), (2, 3, 0.8),
(3, 1, 0.8), (3, 2, 0.7), (3, 3, 0.9);
