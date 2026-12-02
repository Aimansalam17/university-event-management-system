-- Fresh database schema for University Event Management System.
-- Run this against the database selected by DB_NAME. No secrets belong here.
CREATE TABLE IF NOT EXISTS students (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, student_name VARCHAR(150) NOT NULL, email VARCHAR(190) NOT NULL,
 roll_number VARCHAR(60) NOT NULL, department VARCHAR(120) NOT NULL, password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY(id),
 UNIQUE KEY uq_students_email(email), UNIQUE KEY uq_students_roll_number(roll_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS events (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, event_name VARCHAR(180) NOT NULL, category VARCHAR(100) NOT NULL,
 description TEXT NOT NULL, image_path VARCHAR(500) NOT NULL DEFAULT '', event_date DATE NULL,
 venue VARCHAR(180) NOT NULL DEFAULT '', event_time TIME NULL, capacity INT UNSIGNED NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY(id), UNIQUE KEY uq_events_event_name(event_name),
 KEY idx_events_event_date(event_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS registrations (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, student_name VARCHAR(150) NOT NULL, email VARCHAR(190) NOT NULL,
 roll_number VARCHAR(60) NOT NULL, department VARCHAR(120) NOT NULL, event_name VARCHAR(180) NOT NULL,
 student_id INT UNSIGNED NULL, registration_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(id), UNIQUE KEY uq_registration_student_event(roll_number,event_name),
 KEY idx_registrations_student_id(student_id), KEY idx_registrations_event_name(event_name),
 KEY idx_registrations_registration_date(registration_date),
 CONSTRAINT fk_registrations_student FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO events(event_name,category,description,image_path,venue,event_date,event_time,capacity) VALUES
('Sports Festival','Sports','Bring your energy and cheer for your team.','images/sports-festival.jpg','University Sports Ground',NULL,NULL,200),
('Tech Seminar','Technology','Explore ideas, technology and new opportunities with guest speakers.','https://images.unsplash.com/photo-1544531586-fde5298cdd40?auto=format&fit=crop&w=900&q=85','Main Auditorium',NULL,NULL,120),
('Cultural Festival','Culture','Celebrate creativity, traditions and campus life.','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=85','University Main Lawn',NULL,NULL,300),
('Coding Hackathon','Technology','Work in teams, solve coding challenges and present your ideas.','https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=900&q=85','Computer Lab',NULL,NULL,80),
('Career & Job Fair','Career','Meet employers, explore career paths and learn about internship opportunities.','https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=900&q=85','University Main Hall',NULL,NULL,250),
('Project Exhibition','Competition','Showcase student projects, creative solutions and semester work.','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=900&q=85','Science Block',NULL,NULL,150),
('Debate & Public Speaking','Competition','Share your ideas and build confidence in a friendly speaking competition.','https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=900&q=85','Seminar Room',NULL,NULL,100),
('Educational Workshop','Education','Take part in a practical workshop and learn new academic skills.','https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=900&q=85','Lecture Theatre',NULL,NULL,100)
ON DUPLICATE KEY UPDATE category=VALUES(category),description=VALUES(description),image_path=VALUES(image_path),venue=VALUES(venue),capacity=VALUES(capacity);
