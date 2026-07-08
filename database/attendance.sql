CREATE DATABASE IF NOT EXISTS attendance_db;
USE attendance_db;

CREATE TABLE attendance (

    id BIGINT AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT,

    jadwal_id BIGINT,

    scan_time DATETIME,

    status ENUM('Hadir','Terlambat','Tidak Hadir')
    DEFAULT 'Hadir',

    device VARCHAR(100),

    ip_address VARCHAR(100),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);