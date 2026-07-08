CREATE DATABASE IF NOT EXISTS report_db;
USE report_db;

CREATE TABLE reports (

    id BIGINT AUTO_INCREMENT PRIMARY KEY,

    jadwal_id BIGINT,

    total_hadir INT DEFAULT 0,

    total_terlambat INT DEFAULT 0,

    total_tidak_hadir INT DEFAULT 0,

    generated_at DATETIME,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);