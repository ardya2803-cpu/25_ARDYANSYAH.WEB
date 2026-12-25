CREATE DATABASE IF NOT EXISTS dasar_web;
USE dasar_web;
CREATE TABLE IF NOT EXISTS m_user (user_id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(20) UNIQUE, password VARCHAR(255), nama VARCHAR(100), level VARCHAR(20));
CREATE TABLE IF NOT EXISTS m_kategori (kategori_id INT AUTO_INCREMENT PRIMARY KEY, kategori_kode VARCHAR(20), kategori_nama VARCHAR(100));
CREATE TABLE IF NOT EXISTS m_buku (buku_id INT AUTO_INCREMENT PRIMARY KEY, kategori_id INT, buku_kode VARCHAR(20), buku_nama VARCHAR(200), jumlah INT);
INSERT IGNORE INTO m_user (username, password, nama, level) VALUES ('admin', '$2y$10$zgDpbxhxgoUcWpErb4KAn.RsDpOnGFSD.wkFWyhCZGqiUANlzRy4q', 'Administrator', 'admin');
