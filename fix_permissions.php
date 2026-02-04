<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
}

$currentUserId = $_SESSION['user_id'];
$db = new Database();
$conn = $db->connect();

// Update 'Art Class' event to be owned by the current user
$sql = "UPDATE events SET user_id = ? WHERE title = 'Art Class'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $currentUserId);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "Success: 'Art Class' event ownership transferred to User ID $currentUserId.";
    } else {
        echo "Notice: No 'Art Class' event found or you are already the owner.";
    }
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
