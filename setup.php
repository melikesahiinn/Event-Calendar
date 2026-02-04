<?php
// Simplistic setup script
$host = '127.0.0.1';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = file_get_contents('chronosphere.sql');

if ($conn->multi_query($sql)) {
    echo "<h1>ChronoSphere Database Initialized 🚀</h1>";
    echo "<p>Users created:</p>";
    echo "<ul><li><strong>admin</strong> (password123)</li><li><strong>chronos_user</strong> (password123)</li></ul>";
    echo "<a href='login.php'>Proceed to Login</a>";
} else {
    echo "Error creating database: " . $conn->error;
}

$conn->close();
?>
