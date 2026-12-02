<?php
// Keep older live databases compatible with the current event catalogue.
try {
    // Older database versions may not have these optional event columns.
    $requiredColumns = [
        'venue' => "ALTER TABLE events ADD COLUMN venue VARCHAR(180) NOT NULL DEFAULT ''",
        'capacity' => "ALTER TABLE events ADD COLUMN capacity INT UNSIGNED NULL",
        'event_time' => "ALTER TABLE events ADD COLUMN event_time TIME NULL"
    ];
    foreach ($requiredColumns as $column => $alterSql) {
        $check = $conn->prepare("SHOW COLUMNS FROM events LIKE ?");
        $check->execute([$column]);
        if (!$check->fetch()) {
            try {
                $conn->exec($alterSql);
            } catch (PDOException $alterError) {
                // Concurrent first page requests can race while adding the same column.
                $recheck = $conn->prepare("SHOW COLUMNS FROM events LIKE ?");
                $recheck->execute([$column]);
                if (!$recheck->fetch()) {
                    throw $alterError;
                }
            }
        }
    }

    // Idempotent starter events; existing admin-edited records are preserved.
    $starterEvents = [
        ['AI & Innovation Showcase','Technology','Explore practical AI ideas, student prototypes and emerging technology projects.','https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&w=1000&q=85','Innovation Lab',100],
        ['Debate & Public Speaking','Competition','Share your ideas, practise confident speaking and take part in a friendly campus debate.','https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=1000&q=85','Main Auditorium',120],
        ['Entrepreneurship Expo','Career','Discover student business ideas, creative pitches and opportunities to connect with mentors.','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1000&q=85','Business School Hall',150],
        ['Photography Exhibition','Culture','Enjoy a student photography showcase featuring campus life, creativity and visual storytelling.','https://images.unsplash.com/photo-1452587925148-ce544e77e70d?auto=format&fit=crop&w=1000&q=85','Arts Gallery',90],
        ['Alumni Networking Session','Career','Meet graduates, hear career journeys and learn from alumni experiences.','https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1000&q=85','Conference Room',100],
        ['Community Volunteer Day','Education','Join a campus community initiative focused on teamwork, service and positive local impact.','https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?auto=format&fit=crop&w=1000&q=85','University Main Lawn',180],
        ['Robotics & Engineering Day','Technology','See student-built engineering models, robotics demonstrations and creative technical projects.','https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&w=1000&q=85','Engineering Block',110],
        ['Literature & Book Fair','Education','Explore books, student writing and conversations about reading and ideas.','https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1000&q=85','Central Library',140],
        ['Music & Arts Evening','Culture','Enjoy an evening celebrating student creativity, visual arts and campus performances.','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1000&q=85','University Main Lawn',220],
        ['Research Poster Day','Education','Discover student research topics and learn how projects are developed and presented.','https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1000&q=85','Science Block',100]
    ];

    $conn->exec("UPDATE events SET image_path='https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=1000&q=85' WHERE event_name='Sports Festival' AND (image_path='' OR image_path='images/sports-festival.jpg')");
    $insertEvent = $conn->prepare('INSERT IGNORE INTO events (event_name,category,description,image_path,venue,capacity) VALUES (?,?,?,?,?,?)');
    foreach ($starterEvents as $event) {
        $insertEvent->execute($event);
    }
} catch (Throwable $e) {
    error_log('Starter event setup failed: ' . $e->getMessage());
}
