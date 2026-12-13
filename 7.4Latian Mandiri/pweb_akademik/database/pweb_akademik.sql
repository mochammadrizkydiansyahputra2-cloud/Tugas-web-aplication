-- Import file ini lewat phpMyAdmin / HeidiSQL
CREATE DATABASE IF NOT EXISTS pweb_akademik CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE pweb_akademik;

CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    address    TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Jika tabel users lama sudah ada (tanpa kolom password / created_at), jalankan:
-- ALTER TABLE users ADD COLUMN password VARCHAR(255) NOT NULL AFTER email;
-- ALTER TABLE users ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;
-- ALTER TABLE users ADD UNIQUE (email);
