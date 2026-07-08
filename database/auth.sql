CREATE DATABASE IF NOT EXISTS auth_db;

USE auth_db;

CREATE TABLE roles(

id INT AUTO_INCREMENT PRIMARY KEY,

nama_role VARCHAR(30)

);

INSERT INTO roles(nama_role)

VALUES
('Admin'),
('Pengajar'),
('Mahasiswa');

CREATE TABLE users(

id INT AUTO_INCREMENT PRIMARY KEY,

role_id INT,

nama VARCHAR(100),

email VARCHAR(100) UNIQUE,

password VARCHAR(255),

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

FOREIGN KEY(role_id)
REFERENCES roles(id)

);