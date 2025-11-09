CREATE DATABASE db_motorbekas;
USE db_motorbekas;

--Tabel data motor
CREATE TABLE motor (
    id_motor INT AUTO_INCREMENT PRIMARY KEY,
    merk VARCHAR(100),
    tipe VARCHAR(100),
    tahun INT,
    harga DECIMAL(12, 2),
    stok INT 
);

--Tabel Transaksi 
CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    id_motor INT,
    tanggal DATE,
    jumlah INT,
    total DECIMAL(12, 2),
    FOREIGN KEY (id_motor) REFERENCES motor(id_motor)
);

-- Tabel User
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert a default user (username: admin, password: admin123)
INSERT INTO users (username, password) VALUES ('admin', 'admin123');