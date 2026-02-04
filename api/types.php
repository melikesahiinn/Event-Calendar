<?php
require_once '../db.php';
requireLogin();

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

$db = new Database();
$conn = $db->connect();

if ($method === 'GET') {
    // Public read for authenticated users
    $result = $conn->query("SELECT * FROM event_types ORDER BY name");
    $types = [];
    while($row = $result->fetch_assoc()) $types[] = $row;
    echo json_encode(['success' => true, 'types' => $types]);
    
} elseif ($method === 'POST') {
    if (!$isAdmin) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $action = $_POST['action'] ?? 'create';
    
    if ($action === 'create') {
        $name = $_POST['name'];
        $color = $_POST['color'];
        
        $stmt = $conn->prepare("INSERT INTO event_types (name, color) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $color);
        
        if ($stmt->execute()) {
             logActivity($_SESSION['user_id'], 'admin_create_type', "Created type: $name");
             echo json_encode(['success' => true]);
        } else {
             echo json_encode(['success' => false, 'message' => 'Failed to create type']);
        }
        
    } elseif ($action === 'update') {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $color = $_POST['color'];
        
        $stmt = $conn->prepare("UPDATE event_types SET name = ?, color = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $color, $id);
        
        if ($stmt->execute()) {
             logActivity($_SESSION['user_id'], 'admin_update_type', "Updated type ID: $id");
             echo json_encode(['success' => true]);
        } else {
             echo json_encode(['success' => false, 'message' => 'Failed to update']);
        }

    } elseif ($action === 'delete') {
        $id = $_POST['id'];
        
        // Check usage
        $check = $conn->prepare("SELECT COUNT(*) as c FROM events WHERE type_id = ?");
        $check->bind_param("i", $id);
        $check->execute();
        $cnt = $check->get_result()->fetch_assoc()['c'];
        
        if ($cnt > 0) {
            echo json_encode(['success' => false, 'message' => "Type is in use by $cnt events."]);
            exit;
        }
        
        $stmt = $conn->prepare("DELETE FROM event_types WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
             logActivity($_SESSION['user_id'], 'admin_delete_type', "Deleted type ID: $id");
             echo json_encode(['success' => true]);
        } else {
             echo json_encode(['success' => false, 'message' => 'Failed to delete']);
        }
    }
}
$conn->close();
?>
