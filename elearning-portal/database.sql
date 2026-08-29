-- ============================================================
-- E-Learning Portal Database Schema
-- Capstone Project | ApexPlanet Software Pvt. Ltd
-- ============================================================

CREATE DATABASE IF NOT EXISTS elearning_portal;
USE elearning_portal;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','instructor','admin') DEFAULT 'student',
    otp VARCHAR(10),
    otp_expiry DATETIME,
    is_verified TINYINT(1) DEFAULT 0,
    profile_pic VARCHAR(255) DEFAULT 'assets/default-avatar.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses Table
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    category_id INT,
    instructor_id INT,
    thumbnail VARCHAR(255) DEFAULT 'assets/default-course.jpg',
    price DECIMAL(10,2) DEFAULT 0.00,
    duration VARCHAR(50),
    level ENUM('Beginner','Intermediate','Advanced') DEFAULT 'Beginner',
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (instructor_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Lessons Table
CREATE TABLE lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT,
    video_url VARCHAR(255),
    order_num INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Enrollments Table
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed TINYINT(1) DEFAULT 0,
    progress INT DEFAULT 0,
    UNIQUE KEY unique_enrollment (user_id, course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Lesson Progress Table
CREATE TABLE lesson_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    completed TINYINT(1) DEFAULT 0,
    completed_at TIMESTAMP NULL,
    UNIQUE KEY unique_progress (user_id, lesson_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

-- OTP Logs Table
CREATE TABLE otp_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    otp VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    used TINYINT(1) DEFAULT 0
);

-- ============================================================
-- Seed Data
-- ============================================================

INSERT INTO categories (name, slug) VALUES
('Web Development', 'web-development'),
('Data Science', 'data-science'),
('Mobile Apps', 'mobile-apps'),
('Design', 'design'),
('Marketing', 'marketing');

-- Admin user (password: Admin@1234)
INSERT INTO users (name, email, password, role, is_verified) VALUES
('Admin User', 'admin@elearning.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1),
('Demo Instructor', 'instructor@elearning.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'instructor', 1),
('Demo Student', 'student@elearning.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 1);

INSERT INTO courses (title, description, category_id, instructor_id, price, duration, level) VALUES
('Complete HTML & CSS Bootcamp', 'Master HTML5 and CSS3 from scratch with real projects.', 1, 2, 0.00, '20 hours', 'Beginner'),
('JavaScript Fundamentals', 'Learn core JavaScript concepts, ES6+, DOM manipulation.', 1, 2, 499.00, '30 hours', 'Intermediate'),
('PHP & MySQL Full Stack', 'Build dynamic web apps with PHP and MySQL database.', 1, 2, 799.00, '40 hours', 'Advanced'),
('Python for Data Science', 'Data analysis, visualization and ML basics with Python.', 2, 2, 999.00, '35 hours', 'Intermediate'),
('UI/UX Design Principles', 'Design beautiful interfaces using Figma and design systems.', 4, 2, 599.00, '15 hours', 'Beginner');

INSERT INTO lessons (course_id, title, content, order_num) VALUES
(1, 'Introduction to HTML', 'HTML stands for HyperText Markup Language...', 1),
(1, 'HTML Tags & Elements', 'Learn about common HTML tags...', 2),
(1, 'CSS Basics', 'CSS is used to style HTML elements...', 3),
(1, 'Flexbox Layout', 'CSS Flexbox is a powerful layout tool...', 4),
(2, 'Variables & Data Types', 'JavaScript variables store data...', 1),
(2, 'Functions & Scope', 'Functions are reusable blocks of code...', 2),
(2, 'DOM Manipulation', 'The Document Object Model...', 3);

INSERT INTO enrollments (user_id, course_id, progress) VALUES
(3, 1, 75),
(3, 2, 30),
(3, 3, 0);
