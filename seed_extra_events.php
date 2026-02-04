<?php
require_once 'db.php';

$db = new Database();
$conn = $db->connect();

echo "Seeding 10 extra system events...\n";

$events = [
    [
        'title' => 'Midnight Jazz Club',
        'description' => 'An intimate night of smooth jazz and soulful rhythms under the stars.',
        'type_id' => 1, // Concert
        'emoji' => '🎷',
        'event_date' => '2026-01-15',
        'start_time' => '22:00:00',
        'end_time' => '02:00:00',
        'venue' => 'Blue Note Lounge',
        'capacity' => 100
    ],
    [
        'title' => 'Indie Film Festival',
        'description' => 'Screening award-winning independent films from around the globe.',
        'type_id' => 3, // Film
        'emoji' => '🎬',
        'event_date' => '2026-01-20',
        'start_time' => '14:00:00',
        'end_time' => '23:00:00',
        'venue' => 'Downtown Cinema',
        'capacity' => 200
    ],
    [
        'title' => 'Abstract Art Expo',
        'description' => 'Explore the boundaries of modern expressionism in this curated gallery walk.',
        'type_id' => 4, // Exhibition
        'emoji' => '🎨',
        'event_date' => '2026-02-05',
        'start_time' => '10:00:00',
        'end_time' => '18:00:00',
        'venue' => 'Metropolitan Gallery',
        'capacity' => 500
    ],
    [
        'title' => 'Full Stack Coding Bootcamp',
        'description' => 'Intensive weekend workshop covering React, Node.js, and modern web architecture.',
        'type_id' => 2, // Workshop
        'emoji' => '💻',
        'event_date' => '2026-02-10',
        'start_time' => '09:00:00',
        'end_time' => '17:00:00',
        'venue' => 'Tech Hub',
        'capacity' => 50
    ],
    [
        'title' => 'Rock Legends Live',
        'description' => 'A tribute night to the greatest rock bands of the 70s and 80s.',
        'type_id' => 1, // Concert
        'emoji' => '🎸',
        'event_date' => '2026-03-01',
        'start_time' => '20:00:00',
        'end_time' => '23:30:00',
        'venue' => 'Stadium Arena',
        'capacity' => 5000
    ],
    [
        'title' => 'Pottery & Clay Workshop',
        'description' => 'Hands-on session learning the art of wheel throwing and glazing.',
        'type_id' => 2, // Workshop
        'emoji' => '🏺',
        'event_date' => '2026-03-12',
        'start_time' => '11:00:00',
        'end_time' => '14:00:00',
        'venue' => 'Artisan Studio',
        'capacity' => 20
    ],
    [
        'title' => 'Sci-Fi Movie Marathon',
        'description' => 'Back-to-back classics including Blade Runner, Dune, and The Matrix.',
        'type_id' => 3, // Film
        'emoji' => '👽',
        'event_date' => '2026-03-25',
        'start_time' => '12:00:00',
        'end_time' => '23:59:00',
        'venue' => 'Retro Theater',
        'capacity' => 150
    ],
    [
        'title' => 'Photography Masterclass',
        'description' => 'Learn composition, lighting, and post-processing from National Geographic photographers.',
        'type_id' => 2, // Workshop
        'emoji' => '📷',
        'event_date' => '2026-04-05',
        'start_time' => '09:00:00',
        'end_time' => '16:00:00',
        'venue' => 'City Park & Studio',
        'capacity' => 30
    ],
    [
        'title' => 'Symphony in the Park',
        'description' => 'A free open-air performance of Beethoven and Mozart masterpieces.',
        'type_id' => 1, // Concert
        'emoji' => '🎻',
        'event_date' => '2026-04-20',
        'start_time' => '18:00:00',
        'end_time' => '20:30:00',
        'venue' => 'Central Park Amphitheater',
        'capacity' => 1000
    ],
    [
        'title' => 'Future Tech Showcase',
        'description' => 'Experience the latest in VR, AI, and Robotics interactive exhibits.',
        'type_id' => 4, // Exhibition
        'emoji' => '🤖',
        'event_date' => '2026-05-01',
        'start_time' => '10:00:00',
        'end_time' => '19:00:00',
        'venue' => 'Convention Center',
        'capacity' => 2000
    ]
];

$stmt = $conn->prepare("INSERT INTO events (user_id, title, description, type_id, emoji, event_date, start_time, end_time, venue, capacity, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

$userId = 1; // System Admin

foreach ($events as $event) {
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("ississsssi", 
        $userId,
        $event['title'],
        $event['description'],
        $event['type_id'],
        $event['emoji'],
        $event['event_date'],
        $event['start_time'],
        $event['end_time'],
        $event['venue'],
        $event['capacity']
    );
    
    if ($stmt->execute()) {
        echo "Created: " . $event['title'] . "\n";
    } else {
        echo "Error: " . $stmt->error . "\n";
    }
}

echo "Done! 10 events added.\n";
$stmt->close();
$conn->close();
?>
