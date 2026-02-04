<?php
// auth_action.php
require_once 'db.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action === 'signup') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
        exit;
    }

    if ($password !== $confirm) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
        exit;
    }

    $db = new Database();
    $conn = $db->connect();

    // Check availability
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Username already taken.']);
        exit;
    }

    // Register
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $role = 'user'; // Default
    $stmt = $conn->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hash, $role);
    
    if ($stmt->execute()) {
        $userId = $stmt->insert_id;
        logActivity($userId, 'signup', 'User joined the timeline');
        // Auto Login
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
        echo json_encode(['success' => true, 'redirect' => 'dashboard.php']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed.']);
    }
    $conn->close();

} elseif ($action === 'login') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $db = new Database();
    $conn = $db->connect();
    
    $stmt = $conn->prepare("SELECT id, password_hash, role, status FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password_hash'])) {
            if ($row['status'] !== 'active') {
                echo json_encode(['success' => false, 'message' => 'Account is deactivated.']);
                exit;
            }

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $row['role'];

            // Update Last Login
            $upd = $conn->prepare("UPDATE users SET last_login_at = NOW() WHERE id = ?");
            $upd->bind_param("i", $row['id']);
            $upd->execute();
            
            logActivity($row['id'], 'login', 'User logged in');

            $redirect = ($row['role'] === 'admin') ? 'admin.php' : 'user_dashboard.php';
            echo json_encode(['success' => true, 'redirect' => $redirect]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid credentials.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found.']);
    }
    $conn->close();

} elseif ($action === 'logout') {
    session_destroy();
    header("Location: login.php");
}
?>
