<?php
class Database {
    private $host = '127.0.0.1'; // Using IP to avoid localhost socket issues on some XAMPPs
    private $username = 'root';
    private $password = '';
    private $db_name = 'chronosphere';
    private $conn;

    public function connect() {
        $this->conn = null;
        try {
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
            if ($this->conn->connect_error) {
                die("Connection failed: " . $this->conn->connect_error);
            }
        } catch(Exception $e) {
            echo "Connection Error: " . $e->getMessage();
        }
        return $this->conn;
    }
}

// Global Session Start
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function logActivity($userId, $action, $description) {
    // Helper to log activity
    $db = new Database();
    $conn = $db->connect();
    $stmt = $conn->prepare("INSERT INTO activities (user_id, action, description) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $userId, $action, $description);
    $stmt->execute();
    $conn->close();
}
?>
