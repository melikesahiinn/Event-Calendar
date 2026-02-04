<?php
require_once 'db.php';

$db = new Database();
$conn = $db->connect();

// Check if Custom category exists
$checkSql = "SELECT id FROM event_types WHERE name = 'Custom'";
$result = $conn->query($checkSql);

if ($result->num_rows == 0) {
    // Insert Custom category
    $sql = "INSERT INTO event_types (name, color) VALUES ('Custom', '#ffaa00')";
    if ($conn->query($sql) === TRUE) {
        echo "Custom category created successfully with ID: " . $conn->insert_id;
    } else {
        echo "Error creating category: " . $conn->error;
    }
} else {
    echo "Custom category already exists.";
}
?>
