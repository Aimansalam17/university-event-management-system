-- Apply ONCE to the existing Railway MySQL database.
-- Adds event details without dropping or changing existing student/registration records.
ALTER TABLE events
 ADD COLUMN venue VARCHAR(180) NOT NULL DEFAULT '' AFTER event_date,
 ADD COLUMN event_time TIME NULL AFTER venue,
 ADD COLUMN capacity INT UNSIGNED NULL AFTER event_time;
INSERT INTO events(event_name,category,description,image_path,venue,capacity) VALUES
('Sports Festival','Sports','Bring your energy and cheer for your team.','images/sports-festival.jpg','University Sports Ground',200),
('Tech Seminar','Technology','Explore ideas, technology and new opportunities with guest speakers.','https://images.unsplash.com/photo-1544531586-fde5298cdd40?auto=format&fit=crop&w=900&q=85','Main Auditorium',120),
('Cultural Festival','Culture','Celebrate creativity, traditions and campus life.','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=85','University Main Lawn',300),
('Coding Hackathon','Technology','Work in teams, solve coding challenges and present your ideas.','https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=900&q=85','Computer Lab',80),
('Career & Job Fair','Career','Meet employers, explore career paths and learn about internship opportunities.','https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=900&q=85','University Main Hall',250),
('Project Exhibition','Competition','Showcase student projects, creative solutions and semester work.','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=900&q=85','Science Block',150),
('Debate & Public Speaking','Competition','Share your ideas and build confidence in a friendly speaking competition.','https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=900&q=85','Seminar Room',100),
('Educational Workshop','Education','Take part in a practical workshop and learn new academic skills.','https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=900&q=85','Lecture Theatre',100)
ON DUPLICATE KEY UPDATE category=VALUES(category),description=VALUES(description),image_path=VALUES(image_path),venue=VALUES(venue),capacity=VALUES(capacity);
