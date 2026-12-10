CREATE DATABASE IF NOT EXISTS clinic_db;

USE clinic_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_name VARCHAR(100) NOT NULL,
    specialty VARCHAR(100) NOT NULL
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    doctor_name VARCHAR(100) NOT NULL,
    appointment_date DATE NOT NULL,
    reason TEXT
);

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL
);

INSERT INTO users (username, password)
VALUES
('admin', 'admin123');

INSERT INTO doctors (doctor_name, specialty)
VALUES
('Dr. Sarah Smith', 'General Practitioner'),
('Dr. Michael Jones', 'Pediatrician'),
('Dr. Lisa Williams', 'Cardiologist')