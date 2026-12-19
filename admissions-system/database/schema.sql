-- create database
CREATE DATABASE IF NOT EXISTS admissions_db;
USE admissions_db;

-- create user table 
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL ,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- create tickets table
CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    category ENUM('registration', 'documents', 'general') NOT NULL,
    question TEXT NOT NULL,
    status ENUM('open', 'closed', 'in_progress') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

-- create ticket_replies table
CREATE TABLE IF NOT EXISTS ticket_replies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample data into users table
INSERT INTO users (first_name, last_name, email, password, role) VALUES
('admin', 'User1', 'admin1@alaqsa.ps', '$2y$10$PQU/xo/uAtUYhQwsjNk47e6kkV9T0eo89MhwyUx66mq9Uiw/LVn/O', 'admin'); -- hash for '123456'

INSERT INTO users (first_name, last_name, email, password, role) VALUES
('Samar', 'Bal', 'samar@std.alaqsa.ps', '$2y$10$PQU/xo/uAtUYhQwsjNk47e6kkV9T0eo89MhwyUx66mq9Uiw/LVn/O', 'student'); -- hash for '123456'