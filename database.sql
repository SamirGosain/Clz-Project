CREATE DATABASE IF NOT EXISTS college_event_hub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE college_event_hub;

CREATE TABLE IF NOT EXISTS events (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(120) NOT NULL,
 description TEXT NOT NULL,
 event_date DATE NULL,
 icon VARCHAR(80) NOT NULL DEFAULT 'fa-calendar-check',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS registrations (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL,
 phone VARCHAR(30) NULL,
 event_id INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_event_email (email,event_id),
 CONSTRAINT fk_registration_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS messages (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL,
 message TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(80) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO events (title,description,event_date,icon) VALUES
('Tech Training','Competitions, coding events and practical workshops.','2027-01-20','fa-laptop-code'),
('Sports Week','Football, cricket, basketball and more.','2027-02-10','fa-futbol'),
('Cultural Program','Celebrate talent through dance, music and poetry.','2027-03-05','fa-masks-theater');
