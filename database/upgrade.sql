-- Run this file ONCE in phpMyAdmin > university_events > SQL.
-- Existing registrations are preserved.
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  roll_number VARCHAR(50) NOT NULL UNIQUE,
  department VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  event_name VARCHAR(100) NOT NULL UNIQUE,
  category VARCHAR(50) NOT NULL,
  description VARCHAR(255) NOT NULL,
  image_path VARCHAR(255) NOT NULL DEFAULT '',
  event_date DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE registrations ADD COLUMN student_id INT NULL;

INSERT IGNORE INTO events (event_name, category, description, image_path) VALUES
('Sports Festival','SPORTS','Bring your energy and cheer for your team.','images/sports-festival.jpg'),
('Tech Seminar','LEARNING','Explore ideas, technology and new opportunities.','https://images.unsplash.com/photo-1544531586-fde5298cdd40?auto=format&fit=crop&w=1000&q=85'),
('Cultural Festival','CULTURE','Celebrate creativity, traditions and campus life.','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1000&q=85');
