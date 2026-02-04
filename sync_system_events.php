<?php
require_once 'db.php';

$db = new Database();
$conn = $db->connect();

echo "Syncing all system events to all users...\n\n";

// Get all system events (User 1, Non-Custom)
$systemEventsQuery = "
    SELECT e.id, e.title, e.event_date, et.name as type_name
    FROM events e
    JOIN event_types et ON e.type_id = et.id
    WHERE e.user_id = 1 AND et.name != 'Custom'
    ORDER BY e.event_date ASC
";

$systemEvents = $conn->query($systemEventsQuery);

if ($systemEvents->num_rows === 0) {
    echo "No system events found.\n";
    exit;
}

echo "Found " . $systemEvents->num_rows . " system events.\n\n";

// Get all active users
$usersQuery = "SELECT id, username FROM users WHERE status = 'active'";
$users = $conn->query($usersQuery);

if ($users->num_rows === 0) {
    echo "No active users found.\n";
    exit;
}

echo "Found " . $users->num_rows . " active users.\n\n";

// Prepare insert statement
$insertStmt = $conn->prepare("INSERT IGNORE INTO user_calendar (user_id, event_id, scheduled_date) VALUES (?, ?, ?)");

$totalAdded = 0;
$systemEventsArray = [];
while ($event = $systemEvents->fetch_assoc()) {
    $systemEventsArray[] = $event;
}

// Reset users result for iteration
$users->data_seek(0);
$usersArray = [];
while ($user = $users->fetch_assoc()) {
    $usersArray[] = $user;
}

// Add each system event to each user's calendar
foreach ($systemEventsArray as $event) {
    echo "Processing: {$event['title']} ({$event['event_date']})...\n";
    
    foreach ($usersArray as $user) {
        $insertStmt->bind_param("iis", $user['id'], $event['id'], $event['event_date']);
        if ($insertStmt->execute()) {
            if ($conn->affected_rows > 0) {
                $totalAdded++;
            }
        }
    }
}

echo "\n✅ DONE!\n";
echo "Total calendar entries added: $totalAdded\n";
echo "\nAll system events are now in all users' calendars.\n";

$insertStmt->close();
$conn->close();
?>
