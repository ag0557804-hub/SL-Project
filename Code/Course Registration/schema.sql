-- Course Registration System - Database Schema
CREATE DATABASE IF NOT EXISTS course_reg_system;
USE course_reg_system;

-- Users (login/registration)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','student') NOT NULL DEFAULT 'student',
    created_at DATETIME NOT NULL
);

-- Students
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    student_code VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    department VARCHAR(100),
    created_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Courses
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(150) NOT NULL,
    credit_hours INT NOT NULL DEFAULT 3,
    department VARCHAR(100),
    capacity INT NOT NULL DEFAULT 40,
    registration_deadline DATE NULL,
    created_at DATETIME NOT NULL
);

-- Registrations (many-to-many between students and courses)
CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    registration_date DATETIME NOT NULL,
    status ENUM('active','dropped') NOT NULL DEFAULT 'active',
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_active_reg (student_id, course_id)
);

-- Seed admin user
INSERT INTO users (full_name, email, password, role, created_at) VALUES
('System Admin', 'admin@example.com', 'admin123', 'admin', NOW());