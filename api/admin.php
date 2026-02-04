<?php
require_once '../db.php';
requireLogin();

header('Content-Type: application/json');

if ($_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Access Denied']);
    exit;
}

$db = new Database();
$conn = $db->connect();
$action = $_REQUEST['action'] ?? '';

if ($action === 'stats') {
    // Stats Dashboard
    $uCount = $conn->query("SELECT count(*) as c FROM users")->fetch_assoc()['c'];
    $uActive = $conn->query("SELECT count(*) as c FROM users WHERE status='active'")->fetch_assoc()['c'];
    $eCount = $conn->query("SELECT count(*) as c FROM events")->fetch_assoc()['c'];
    $eToday = $conn->query("SELECT count(*) as c FROM events WHERE event_date = CURDATE()")->fetch_assoc()['c'];

    echo json_encode(['success' => true, 'stats' => [
        'users_total' => $uCount,
        'users_active' => $uActive,
        'events_total' => $eCount,
        'events_today' => $eToday
    ]]);

} elseif ($action === 'list_users') {
    $search = $_GET['search'] ?? '';
    $sql = "SELECT id, username, role, status, created_at, last_login_at FROM users";
    if ($search) {
        $sql .= " WHERE username LIKE '%" . $conn->real_escape_string($search) . "%'";
    }
    $sql .= " ORDER BY id ASC";
    
    $res = $conn->query($sql);
    $users = [];
    while($row = $res->fetch_assoc()) $users[] = $row;
    
    echo json_encode(['success' => true, 'users' => $users]);

} elseif ($action === 'create_user') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $role = $_POST['role'];
    $status = $_POST['status'];
    
    if ($password !== $confirm) {
        echo json_encode(['success' => false, 'message' => 'Password mismatch']);
        exit;
    }
    
    // Check Unique
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Username taken']);
        exit;
    }
    
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, password_hash, role, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $hash, $role, $status);
    
    if ($stmt->execute()) {
        logActivity($_SESSION['user_id'], 'create_user', "Created user $username");
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Create failed']);
    }

} elseif ($action === 'update_user') {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    $status = $_POST['status'];
    // Optional password reset
    $password = $_POST['password'] ?? '';
    
    // Check if new username is taken by someone else
    $check = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
    $check->bind_param("si", $username, $id);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
         echo json_encode(['success' => false, 'message' => 'Username taken']);
         exit;
    }
    
    if ($password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET username=?, role=?, status=?, password_hash=? WHERE id=?");
        $stmt->bind_param("ssssi", $username, $role, $status, $hash, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username=?, role=?, status=? WHERE id=?");
        $stmt->bind_param("sssi", $username, $role, $status, $id);
    }
    
    if ($stmt->execute()) {
        logActivity($_SESSION['user_id'], 'update_user', "Updated user #$id");
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }

} elseif ($action === 'delete_user') {
    $id = $_POST['id'];
    if ($id == $_SESSION['user_id']) {
        echo json_encode(['success' => false, 'message' => 'Cannot delete self']);
        exit;
    }
    
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        logActivity($_SESSION['user_id'], 'delete_user', "Deleted user #$id");
        echo json_encode(['success' => true]);
    } else {
         echo json_encode(['success' => false, 'message' => 'Delete failed']);
    }

} elseif ($action === 'get_user_summary') {
    // Basic stats for a specific user row in table
    // or loaded for detail view.
    // Let's implement getting basic count for list if needed, but easier to do simple join count in list query if performance allows.
    // For now, list query in list_users is simple.
}

$conn->close();
?>
