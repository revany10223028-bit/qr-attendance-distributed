CREATE DATABASE IF NOT EXISTS qr_db;
USE qr_db;

CREATE TABLE jadwal (

    id BIGINT AUTO_INCREMENT PRIMARY KEY,

    mata_kuliah VARCHAR(100),

    kelas VARCHAR(20),

    tanggal DATE,

    jam_mulai TIME,

    jam_selesai TIME,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE qr_codes (

    id BIGINT AUTO_INCREMENT PRIMARY KEY,

    jadwal_id BIGINT,

    qr_token VARCHAR(255) UNIQUE,

    expired_at DATETIME,

    status ENUM('aktif','expired') DEFAULT 'aktif',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);