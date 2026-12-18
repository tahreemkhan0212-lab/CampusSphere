CREATE DATABASE IF NOT EXISTS campus_sphere_ready CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_sphere_ready;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO admins (name, username, password_hash) VALUES ('Administrator', 'admin', '$2y$12$Vbm.PJiNBF9TVTy0DEuZAeGQehRVNG.nkgoxrDAdLy1W4dtYMtRRm');

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(25) DEFAULT NULL,
  course VARCHAR(100) NOT NULL,
  year_level VARCHAR(30) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_name VARCHAR(120) NOT NULL,
  course_code VARCHAR(30) NOT NULL UNIQUE,
  duration VARCHAR(50) NOT NULL,
  description TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS notices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  message TEXT NOT NULL,
  publish_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO courses (course_name, course_code, duration, description) VALUES
('Bachelor of Computer Applications', 'BCA', '3 Years', 'A foundation in software development, databases and computing.'),
('Master of Computer Applications', 'MCA', '2 Years', 'Advanced study in computer applications and software engineering.'),
('Bachelor of Business Administration', 'BBA', '3 Years', 'Business management, leadership and entrepreneurship.'),
('Bachelor of Commerce', 'BCOM', '3 Years', 'Accounting, finance, taxation and commerce.'),
('Bachelor of Science', 'BSC', '3 Years', 'Science fundamentals with practical learning.'),
('Bachelor of Technology', 'BTECH', '4 Years', 'Engineering principles, technology and innovation.');

INSERT INTO notices (title, message, publish_date) VALUES
('Welcome to the new academic term', 'Students are requested to check their course details and keep their contact information updated.', CURDATE()),
('Library orientation', 'Library orientation sessions will be announced by the academic office.', DATE_ADD(CURDATE(), INTERVAL 3 DAY));
