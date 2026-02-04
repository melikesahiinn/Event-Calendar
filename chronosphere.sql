-- ChronoSphere Database Schema (v2 - God Mode)
CREATE DATABASE IF NOT EXISTS chronosphere;
USE chronosphere;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS user_calendar;
DROP TABLE IF EXISTS activities;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS event_types;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login_at TIMESTAMP NULL
);

-- Event Types Table
CREATE TABLE event_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    color VARCHAR(7) NOT NULL DEFAULT '#00f3ff', -- Hex code
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events Table
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    emoji VARCHAR(20) NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NULL,
    description TEXT,
    instructor VARCHAR(100) NULL,
    venue VARCHAR(150) NULL,
    address VARCHAR(255) NULL,
    capacity INT NULL,
    registered_count INT DEFAULT 0,
    event_mode ENUM('in-person', 'online', 'hybrid') DEFAULT 'in-person',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (type_id) REFERENCES event_types(id) ON DELETE CASCADE
);

-- Activities Log
CREATE TABLE activities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(50) NOT NULL,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- User Calendar (Personal Event Planning)
CREATE TABLE user_calendar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    scheduled_date DATE NOT NULL,
    invited_by INT NULL, -- ID of the user who sent the invite
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (invited_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_user_event_date (user_id, event_id, scheduled_date)
);

-- Event Invitations Table
CREATE TABLE invitations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    event_id INT NOT NULL,
    status ENUM('pending', 'approved', 'declined') DEFAULT 'pending',
    message VARCHAR(255) DEFAULT 'Let’s go together?',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- Seed Data

-- Users (Password: password123)
-- Hash: $2y$10$CIlX8pzMmCNO2frTeJki6.Ped82Qs9t9MYSIMm37u6Q3lp3L5fqxC
INSERT INTO users (username, password_hash, role) VALUES 
('admin', '$2y$10$CIlX8pzMmCNO2frTeJki6.Ped82Qs9t9MYSIMm37u6Q3lp3L5fqxC', 'admin'),
('chronos_user', '$2y$10$CIlX8pzMmCNO2frTeJki6.Ped82Qs9t9MYSIMm37u6Q3lp3L5fqxC', 'user'),
('jane_doe', '$2y$10$CIlX8pzMmCNO2frTeJki6.Ped82Qs9t9MYSIMm37u6Q3lp3L5fqxC', 'user');

-- Event Types (Real Event Categories)
INSERT INTO event_types (name, color) VALUES 
('Concert', '#bc13fe'),     -- Purple
('Workshop', '#00f3ff'),    -- Cyan
('Film', '#0aff0a'),        -- Green
('Exhibition', '#ff003c');  -- Red

-- Events
INSERT INTO events (user_id, type_id, title, emoji, event_date, start_time, end_time, description, instructor, venue, address, capacity, registered_count, event_mode) VALUES
-- User's personal events
(2, 3, 'Morning Meditation', '🧘', CURDATE(), '07:00:00', '07:30:00', 'Align the chakras before coding.', NULL, 'Home', NULL, NULL, 0, 'online'),
(2, 2, 'Deep Work Session', '💻', CURDATE(), '09:00:00', '11:00:00', 'Focus on ChronoSphere.', NULL, 'Office', NULL, NULL, 0, 'in-person'),
(3, 1, 'Art Class', '🎨', CURDATE(), '14:00:00', '16:00:00', 'Painting landscapes.', 'Prof. Emily Chen', 'Art Studio B', '123 Creative Ave', 25, 18, 'in-person'),

-- Public Events for Homepage (Future dates)
-- Concerts
(1, 1, 'Neon Nights: Electronic Symphony', '🎵', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '20:00:00', '23:00:00', 'Immersive electronic music experience featuring top DJs and visual artists', 'DJ Nexus & VJ Aurora', 'Cyber Arena', '456 Tech Boulevard, Downtown', 2000, 1247, 'in-person'),
(1, 1, 'Jazz Under the Stars', '🎷', DATE_ADD(CURDATE(), INTERVAL 14 DAY), '19:00:00', '22:00:00', 'Elegant jazz performance under the night sky with renowned musicians', 'Miles Quartet', 'Moonlight Pavilion', '789 Garden Street, Riverside', 500, 342, 'in-person'),
(1, 1, 'Rock Revolution Festival', '🎸', DATE_ADD(CURDATE(), INTERVAL 21 DAY), '18:00:00', '23:59:00', 'High-energy rock music festival featuring 10+ bands', 'Various Artists', 'Thunder Dome', '321 Stadium Road, West End', 5000, 3856, 'in-person'),

-- Workshops
(1, 2, 'Digital Art Masterclass', '🎨', DATE_ADD(CURDATE(), INTERVAL 5 DAY), '10:00:00', '16:00:00', 'Learn advanced digital art techniques from industry professionals', 'Sarah Martinez', 'Creative Hub Studio', '555 Innovation Lane, Arts District', 30, 24, 'hybrid'),
(1, 2, 'Photography Fundamentals', '📷', DATE_ADD(CURDATE(), INTERVAL 12 DAY), '09:00:00', '17:00:00', 'Master the basics of photography composition and lighting', 'David Chen', 'Vision Studio', '888 Lens Avenue, Photo Quarter', 20, 15, 'in-person'),
(1, 2, 'Creative Writing Workshop', '✍️', DATE_ADD(CURDATE(), INTERVAL 19 DAY), '14:00:00', '18:00:00', 'Unleash your storytelling potential with expert guidance', 'Dr. Amanda Rivers', 'Literary Lounge', '234 Book Street, Writer''s Corner', 15, 12, 'online'),

-- Film Screenings
(1, 3, 'Sci-Fi Cinema Night', '🎬', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '19:00:00', '22:00:00', 'Classic sci-fi movie marathon featuring Blade Runner and The Matrix', 'Film Society', 'Quantum Theater', '777 Cinema Drive, Entertainment District', 200, 156, 'in-person'),
(1, 3, 'Classic Film Retrospective', '🎞️', DATE_ADD(CURDATE(), INTERVAL 10 DAY), '18:00:00', '21:00:00', 'Timeless cinema masterpieces from the golden age of Hollywood', 'Prof. Robert Klein', 'Vintage Cinema', '999 Retro Road, Historic Quarter', 150, 98, 'in-person'),
(1, 3, 'Documentary Showcase', '📽️', DATE_ADD(CURDATE(), INTERVAL 17 DAY), '20:00:00', '23:00:00', 'Award-winning documentaries exploring contemporary issues', 'Documentary Guild', 'Reality Screen', '111 Truth Avenue, Media Center', 100, 67, 'hybrid'),

-- Exhibitions
(1, 4, 'Future Visions: Digital Art', '🖼️', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '10:00:00', '18:00:00', 'Contemporary digital art exhibition featuring emerging artists', 'Curator: Lisa Wong', 'Modern Gallery', '222 Art Plaza, Gallery District', 300, 189, 'in-person'),
(1, 4, 'Contemporary Sculpture', '🗿', DATE_ADD(CURDATE(), INTERVAL 9 DAY), '11:00:00', '19:00:00', 'Modern sculptural masterpieces from international artists', 'Curator: James Park', 'Artspace Central', '333 Sculpture Way, Museum Row', 250, 142, 'in-person'),
(1, 4, 'Photography: Urban Stories', '📸', DATE_ADD(CURDATE(), INTERVAL 16 DAY), '09:00:00', '17:00:00', 'Urban life through the lens of award-winning photographers', 'Curator: Maria Santos', 'City Museum', '444 Heritage Street, Cultural Center', 400, 267, 'in-person');

-- Activity Log
INSERT INTO activities (user_id, action, description) VALUES
(1, 'system_init', 'ChronoSphere v2 initialized'),
(2, 'login', 'User logged in');
