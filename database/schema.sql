
CREATE DATABASE IF NOT EXISTS cseh_bcp
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE cseh_bcp;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(30) UNIQUE NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    email VARCHAR(150),
    department VARCHAR(100),
    level VARCHAR(20),
    status VARCHAR(30),
    internal_note TEXT
);

CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id VARCHAR(30) UNIQUE NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    email VARCHAR(150),
    department VARCHAR(100),
    position VARCHAR(100),
    status VARCHAR(30)
);

CREATE TABLE bank_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id VARCHAR(30) NOT NULL,
    bank_name VARCHAR(100),
    account_name VARCHAR(150),
    account_number VARCHAR(30),
    test_marker VARCHAR(100) DEFAULT NULL
);

CREATE TABLE payroll (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id VARCHAR(30) NOT NULL,
    monthly_salary DECIMAL(12,2),
    payment_status VARCHAR(30) DEFAULT 'Pending'
);

CREATE TABLE exam_flags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flag_name VARCHAR(100) UNIQUE,
    flag_value VARCHAR(255) NOT NULL
);

CREATE TABLE exam_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    flag_name VARCHAR(100),
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    action VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
