<?php
require_once '../db.php';
requireLogin();

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$currentUserId = $_SESSION['user_id'];
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

$db = new Database();
$conn = $db->connect();

if ($method === 'GET') {
    $action = $_GET['action'] ?? 'list';
    
    // NEW: Get recommended events (not in user's calendar)
    if ($action === 'recommended') {
        $userId = $_GET['user_id'] ?? $currentUserId;
        
        // Get all events that are NOT in this user's calendar
        $sql = "SELECT e.*, et.name as type_name, et.color as type_color, u.username as owner_name 
                FROM events e 
                JOIN event_types et ON e.type_id = et.id 
                JOIN users u ON e.user_id = u.id
                WHERE e.id NOT IN (
                    SELECT event_id FROM user_calendar WHERE user_id = ?
                )
                AND e.event_date >= CURDATE()
                ORDER BY e.event_date ASC, e.start_time ASC
                LIMIT 50";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $events = [];
        while($row = $result->fetch_assoc()) $events[] = $row;
        
        echo json_encode(['success' => true, 'events' => $events]);
        exit;
    }
    
    // NEW: Get user's personal calendar events
    if ($action === 'my_calendar') {
        $userId = $_GET['user_id'] ?? $currentUserId;
        $dateStart = $_GET['start'] ?? null;
        $dateEnd = $_GET['end'] ?? null;
        
        $whereClauses = ["uc.user_id = ?"];
        $params = [$userId];
        $types = "i";
        
        if ($dateStart) {
            $whereClauses[] = "uc.scheduled_date >= ?";
            $params[] = $dateStart;
            $types .= "s";
        }
        
        if ($dateEnd) {
            $whereClauses[] = "uc.scheduled_date <= ?";
            $params[] = $dateEnd;
            $types .= "s";
        }
        
        $sql = "SELECT e.*, et.name as type_name, et.color as type_color, 
                       uc.scheduled_date, uc.id as calendar_id,
                       u_inv.username as invited_by_name
                FROM user_calendar uc
                JOIN events e ON uc.event_id = e.id
                JOIN event_types et ON e.type_id = et.id
                LEFT JOIN users u_inv ON uc.invited_by = u_inv.id
                WHERE " . implode(" AND ", $whereClauses) . "
                ORDER BY uc.scheduled_date ASC, e.start_time ASC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $events = [];
        while($row = $result->fetch_assoc()) $events[] = $row;
        
        echo json_encode(['success' => true, 'events' => $events]);
        exit;
    }
    
    // EXISTING: List events (original functionality)
    $targetUser = $_GET['user_id'] ?? null;
    $dateStart = $_GET['start'] ?? null;
    $dateEnd = $_GET['end'] ?? null;
    $typeId = $_GET['type_id'] ?? null;
    
    // User can only view their own, unless Admin
    if (!$isAdmin && $targetUser && $targetUser != $currentUserId) {
        $targetUser = $currentUserId; // Force own
    }
    if (!$isAdmin && !$targetUser) {
        $targetUser = $currentUserId; // Default own
    }
    
    $whereClauses = [];
    $params = [];
    $types = "";
    
    if ($targetUser && $targetUser !== 'all') {
        $whereClauses[] = "e.user_id = ?";
        $params[] = $targetUser;
        $types .= "i";
    }
    
    if ($dateStart) {
        $whereClauses[] = "e.event_date >= ?";
        $params[] = $dateStart;
        $types .= "s";
    }
    
    if ($dateEnd) {
        $whereClauses[] = "e.event_date <= ?";
        $params[] = $dateEnd;
        $types .= "s";
    }
    
    if ($typeId && $typeId !== 'all') {
        $whereClauses[] = "e.type_id = ?";
        $params[] = $typeId;
        $types .= "i";
    }

    // NEW: system_only flag for admin panel
    if (isset($_GET['system_only']) && $_GET['system_only'] == 1) {
        $whereClauses[] = "e.user_id = 1";
        $whereClauses[] = "et.name != 'Custom'";
    }

    $sql = "SELECT e.*, et.name as type_name, et.color as type_color, u.username as owner_name 
            FROM events e 
            JOIN event_types et ON e.type_id = et.id 
            JOIN users u ON e.user_id = u.id";
            
    if (!empty($whereClauses)) {
        $sql .= " WHERE " . implode(" AND ", $whereClauses);
    }
    
    $sql .= " ORDER BY e.event_date ASC, e.start_time ASC";
    
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $events = [];
    while($row = $result->fetch_assoc()) $events[] = $row;
    
    echo json_encode(['success' => true, 'events' => $events]);

} elseif ($method === 'POST') {
    $action = $_POST['action'] ?? 'save';

    // NEW: Add event to user's calendar
    if ($action === 'add_to_calendar') {
        $userId = $_POST['user_id'] ?? $currentUserId;
        $eventId = $_POST['event_id'];
        $scheduledDate = $_POST['scheduled_date'];
        
        // Check if already added
        $check = $conn->prepare("SELECT id FROM user_calendar WHERE user_id = ? AND event_id = ? AND scheduled_date = ?");
        $check->bind_param("iis", $userId, $eventId, $scheduledDate);
        $check->execute();
        
        if ($check->get_result()->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Event already in your calendar']);
            exit;
        }

        // Check for time overlap
        // 1. Get the new event's start and end time
        $eventQuery = $conn->prepare("SELECT start_time, end_time FROM events WHERE id = ?");
        $eventQuery->bind_param("i", $eventId);
        $eventQuery->execute();
        $eventResult = $eventQuery->get_result()->fetch_assoc();
        
        if ($eventResult) {
            $newStart = $eventResult['start_time'];
            $newEnd = $eventResult['end_time'];
            
            // 2. Check for overlapping events in user_calendar for the same date
            // Overlap formula: (StartA < EndB) and (EndA > StartB)
            $overlapSql = "
                SELECT uc.id 
                FROM user_calendar uc
                JOIN events e ON uc.event_id = e.id
                WHERE uc.user_id = ? 
                AND uc.scheduled_date = ?
                AND (e.start_time < ? AND e.end_time > ?)
            ";
            
            $overlapCheck = $conn->prepare($overlapSql);
            $overlapCheck->bind_param("isss", $userId, $scheduledDate, $newEnd, $newStart);
            $overlapCheck->execute();
            
            if ($overlapCheck->get_result()->num_rows > 0) {
                echo json_encode(['success' => false, 'message' => 'Time conflict! You already have an event at this time.']);
                exit;
            }
        }
        
        $stmt = $conn->prepare("INSERT INTO user_calendar (user_id, event_id, scheduled_date) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $userId, $eventId, $scheduledDate);
        
        if ($stmt->execute()) {
            logActivity($userId, 'add_to_calendar', "Added event #$eventId to calendar");
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add event']);
        }
        exit;
    }
    
    // NEW: Remove event from user's calendar
    if ($action === 'remove_from_calendar') {
        $userId = $_POST['user_id'] ?? $currentUserId;
        $eventId = $_POST['event_id'];
        
        $stmt = $conn->prepare("DELETE FROM user_calendar WHERE user_id = ? AND event_id = ?");
        $stmt->bind_param("ii", $userId, $eventId);
        
        if ($stmt->execute()) {
            logActivity($userId, 'remove_from_calendar', "Removed event #$eventId from calendar");
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove event']);
        }
        exit;
    }
    
    // NEW: Reschedule event in user's calendar
    if ($action === 'reschedule') {
        $userId = $_POST['user_id'] ?? $currentUserId;
        $eventId = $_POST['event_id'];
        $newDate = $_POST['new_date'];
        
        $stmt = $conn->prepare("UPDATE user_calendar SET scheduled_date = ? WHERE user_id = ? AND event_id = ?");
        $stmt->bind_param("sii", $newDate, $userId, $eventId);
        
        if ($stmt->execute()) {
            logActivity($userId, 'reschedule_event', "Rescheduled event #$eventId to $newDate");
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to reschedule']);
        }
        exit;
    }

    // EXISTING: Delete event
    if ($action === 'delete') {
        $id = $_POST['id'];
        
        // Ownership Check - Enforced
        if (!$isAdmin) {
             $check = $conn->prepare("SELECT user_id FROM events WHERE id = ?");
             $check->bind_param("i", $id);
             $check->execute();
             $owner = $check->get_result()->fetch_assoc();
             
             // STRICT: Only allow if owner ID matches current User ID
             if (!$owner || $owner['user_id'] != $currentUserId) {
                 echo json_encode(['success' => false, 'message' => 'Unauthorized: You can only delete your own events.']);
                 exit;
             }
        }
        
        $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            logActivity($currentUserId, 'delete_event', "Deleted event #$id");
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Delete failed']);
        }
        exit;
    }

    // EXISTING: CREATE / UPDATE event
    $id = !empty($_POST['id']) ? $_POST['id'] : null;
    $targetUserId = !empty($_POST['user_id']) ? $_POST['user_id'] : $currentUserId;
    
    // Auth Check: Can only create/edit for self unless admin
    if ($targetUserId != $currentUserId && !$isAdmin) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized user target']);
        exit;
    }

    $title = $_POST['title'];
    $date = $_POST['date'];
    $startTime = $_POST['start_time'];
    $endTime = !empty($_POST['end_time']) ? $_POST['end_time'] : date('H:i:s', strtotime($startTime) + 3600);
    $typeId = $_POST['type_id'];
    $emoji = $_POST['emoji'];
    $desc = $_POST['description'] ?? '';
    $instructor = $_POST['instructor'] ?? null;
    $venue = $_POST['venue'] ?? null;
    $address = $_POST['address'] ?? null;
    $eventMode = $_POST['event_mode'] ?? 'in-person';
    $capacity = !empty($_POST['capacity']) ? intval($_POST['capacity']) : null;

    // Overlap Check (Paradox Prevention)
    $excludeSql = $id ? "AND id != ?" : "";
    $checkSql = "SELECT id FROM events WHERE user_id = ? AND event_date = ? $excludeSql AND (start_time < ? AND end_time > ?)";
    
    $stmt = $conn->prepare($checkSql);
    if ($id) {
        $stmt->bind_param("iisss", $targetUserId, $date, $id, $endTime, $startTime);
    } else {
        $stmt->bind_param("isss", $targetUserId, $date, $endTime, $startTime);
    }
    $stmt->execute();

    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Temporal Paradox: Overlap Detected.']);
        exit;
    }

    if ($id) {
        // Edit
        // Ownership Check - Enforced
        if (!$isAdmin) {
             $check = $conn->prepare("SELECT user_id FROM events WHERE id = ?");
             $check->bind_param("i", $id);
             $check->execute();
             $owner = $check->get_result()->fetch_assoc();
             
             // STRICT: Only allow if owner ID matches current User ID
             if (!$owner || $owner['user_id'] != $currentUserId) {
                 echo json_encode(['success' => false, 'message' => 'Unauthorized: You can only edit your own events.']);
                 exit;
             }
        }
        
        $stmt = $conn->prepare("UPDATE events SET title=?, type_id=?, emoji=?, event_date=?, start_time=?, end_time=?, description=?, instructor=?, venue=?, address=?, event_mode=?, capacity=? WHERE id=?");
        $stmt->bind_param("sisssssssssii", $title, $typeId, $emoji, $date, $startTime, $endTime, $desc, $instructor, $venue, $address, $eventMode, $capacity, $id);
        $logAction = 'edit_event';

    } else {
        // Create
        $stmt = $conn->prepare("INSERT INTO events (user_id, title, type_id, emoji, event_date, start_time, end_time, description, instructor, venue, address, event_mode, capacity) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isisssssssssi", $targetUserId, $title, $typeId, $emoji, $date, $startTime, $endTime, $desc, $instructor, $venue, $address, $eventMode, $capacity);
        $logAction = 'create_event';
    }

    if ($stmt->execute()) {
        $newEventId = $id ? $id : $conn->insert_id;
        logActivity($currentUserId, $logAction, "$logAction: $title (User $targetUserId)");
        
        // AUTO-DISTRIBUTE: If this is a system event (User 1 + Non-Custom), add to all users' calendars
        if ($targetUserId == 1 && !$id) { // Only for new events created by admin
            // Check if it's a Custom type
            $typeCheck = $conn->prepare("SELECT name FROM event_types WHERE id = ?");
            $typeCheck->bind_param("i", $typeId);
            $typeCheck->execute();
            $typeName = $typeCheck->get_result()->fetch_assoc()['name'];
            
            if ($typeName !== 'Custom') {
                // Get all active users
                $usersResult = $conn->query("SELECT id FROM users WHERE status = 'active'");
                
                // Add this event to each user's calendar on its scheduled date
                $addStmt = $conn->prepare("INSERT IGNORE INTO user_calendar (user_id, event_id, scheduled_date) VALUES (?, ?, ?)");
                
                while ($user = $usersResult->fetch_assoc()) {
                    $addStmt->bind_param("iis", $user['id'], $newEventId, $date);
                    $addStmt->execute();
                }
                
                logActivity($currentUserId, 'distribute_system_event', "System event #$newEventId distributed to all users");
            }
        }
        
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }

}
$conn->close();
?>
