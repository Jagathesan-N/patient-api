-- Patient Management API - Database Setup
-- Run this file in phpMyAdmin / MySQL CLI before starting the API

CREATE DATABASE IF NOT EXISTS hospital_db;
USE hospital_db;

CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    gender VARCHAR(10) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional sample data
INSERT INTO patients (name, age, gender, phone) VALUES
('Arun Kumar', 35, 'Male', '9876543210'),
('Priya Sharma', 28, 'Female', '9123456780');
