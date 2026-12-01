-- Fresh database schema for University Event Management System.
-- Run this against the database selected by DB_NAME.
-- No credentials or secrets belong in this file.

CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL,
    roll_number VARCHAR(60) NOT NULL,
    department VARCHAR(120) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_students_email (email),
    UNIQUE KEY uq_students_roll_number (roll_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS events (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    event_name VARCHAR(180) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    image_path VARCHAR(500) NOT NULL DEFAULT '',
    event_date DATE NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_events_event_name (event_name),
    KEY idx_events_event_date (event_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS registrations (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL,
    roll_number VARCHAR(60) NOT NULL,
    department VARCHAR(120) NOT NULL,
    event_name VARCHAR(180) NOT NULL,
    student_id INT UNSIGNED NULL,
    registration_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_registration_student_event (roll_number, event_name),
    KEY idx_registrations_student_id (student_id),
    KEY idx_registrations_event_name (event_name),
    KEY idx_registrations_registration_date (registration_date),
    CONSTRAINT fk_registrations_student
        FOREIGN KEY (student_id) REFERENCES students (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed the three events displayed on the public site.
INSERT INTO events (event_name, category, description, image_path, event_date)
VALUES
    ('Sports Festival', 'Sports', 'Bring your energy and cheer for your team.', 'images/sports-festival.jpg', NULL),
    ('Tech Seminar', 'Learning', 'Explore ideas, technology and new opportunities.', 'https://images.unsplash.com/photo-1544531586-fde5298cdd40?auto=format&fit=crop&w=900&q=85', NULL),
    ('Cultural Festival', 'Culture', 'Celebrate creativity, traditions and campus life.', 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=85', NULL)
ON DUPLICATE KEY UPDATE
    category = VALUES(category),
    description = VALUES(description),
    image_path = VALUES(image_path);
