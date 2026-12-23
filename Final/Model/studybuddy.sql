-- Import this file in phpMyAdmin to create the database.
CREATE DATABASE IF NOT EXISTS studybuddy;
USE studybuddy;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    student_id VARCHAR(10) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    program VARCHAR(10) NOT NULL,
    semester INT NOT NULL,
    password VARCHAR(255) NOT NULL,
    attachment_path VARCHAR(255) NULL
);
