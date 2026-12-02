<?php
// Keep older live databases compatible with the current events page.
try {
    $venueColumn = $conn->query("SHOW COLUMNS FROM events LIKE 'venue'")->fetch();
    if (!$venueColumn) {
        $conn->exec("ALTER TABLE events ADD COLUMN venue VARCHAR(180) NOT NULL DEFAULT ''");
    }

    // Idempotent starter events; existing admin-edited events are preserved.
    $starterEvents = [
     ['AI & Innovation Showcase','Technology','Explore practical AI ideas, student prototypes and emerging technology projects.','https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&w=1000&q=85','Innovation Lab',100],
     ['Debate & Public Speaking','Competition','Share your ideas, practise confident speaking and take part in a friendly campus debate.','https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=1000&q=85','Main Auditorium',120],
     ['Entrepreneurship Expo','Career','Discover student business ideas, creative pitches and opportunities to connect with mentors.','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1000&q=85','Business School Hall',150],
     ['Photography Exhibition','Culture','Enjoy a student photography showcase featuring campus life, creativity and visual storytelling.','https://images.unsplash.com/photo-1452587925148-ce544e77e70d?auto=format&fit=crop&w=1000&q=85','Arts Gallery',90],
     ['Alumni Networking Session','Career','Meet graduates, hear career journeys and learn from alumni experiences.','https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1000&q=85','Conference Room',100],
     ['Community Volunteer Day','Education','Join a campus community initiative focused on teamwork, service and positive local impact.','https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?auto=format&fit=crop&w=1000&q=85','University Main Lawn',180]
    ];
    $conn->exec("UPDATE events SET image_path='https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=1000&q=85' WHERE event_name='Sports Festival' AND (image_path='' OR image_path='images/sports-festival.jpg')");
    $insertEvent = $conn->prepare('INSERT IGNORE INTO events (event_name,category,description,image_path,venue,capacity) VALUES (?,?,?,?,?,?)');
    foreach ($starterEvents as $event) { $insertEvent->execute($event); }
} catch (Throwable $e) {
    error_log('Starter event setup failed: ' . $e->getMessage());
}
