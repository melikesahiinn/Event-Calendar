<?php
require_once '../db.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$db = new Database();
$conn = $db->connect();
$userId = $_SESSION['user_id'];

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'search_users':
        $query = $_GET['query'] ?? '';
        if (strlen($query) < 2) {
            echo json_encode(['success' => true, 'users' => []]);
            break;
        }
        $stmt = $conn->prepare("SELECT id, username FROM users WHERE username LIKE ? AND id != ? AND status = 'active' LIMIT 10");
        $searchTerm = "%$query%";
        $stmt->bind_param("si", $searchTerm, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $users = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'users' => $users]);
        break;

    case 'get_invites':
        $stmt = $conn->prepare("
            SELECT i.*, u.username as sender_name, e.title as event_title, e.event_date, e.start_time, e.emoji
            FROM invitations i
            JOIN users u ON i.sender_id = u.id
            JOIN events e ON i.event_id = e.id
            WHERE i.receiver_id = ? AND i.status = 'pending'
            ORDER BY i.created_at DESC
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $invites = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'invites' => $invites]);
        break;

    case 'send_invite':
        $receiverUsername = $_POST['username'] ?? '';
        $eventId = $_POST['event_id'] ?? 0;
        $message = $_POST['message'] ?? 'Let’s go together?';

        // Find receiver ID
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $receiverUsername);
        $stmt->execute();
        $res = $stmt->get_result();
        $receiver = $res->fetch_assoc();

        if (!$receiver) {
            echo json_encode(['success' => false, 'message' => 'User not found']);
            break;
        }

        if ($receiver['id'] == $userId) {
            echo json_encode(['success' => false, 'message' => 'Cannot invite yourself']);
            break;
        }

        // Check if already invited
        $stmt = $conn->prepare("SELECT id FROM invitations WHERE sender_id = ? AND receiver_id = ? AND event_id = ? AND status = 'pending'");
        $stmt->bind_param("iii", $userId, $receiver['id'], $eventId);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Already invited']);
            break;
        }

        $stmt = $conn->prepare("INSERT INTO invitations (sender_id, receiver_id, event_id, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $userId, $receiver['id'], $eventId, $message);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Invite sent to @' . $receiverUsername]);
            logActivity($userId, 'send_invite', "Sent invitation to " . $receiverUsername . " for event " . $eventId);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    case 'respond_invite':
        $inviteId = $_POST['invite_id'] ?? 0;
        $status = $_POST['status'] ?? ''; // 'approved' or 'declined'

        if (!in_array($status, ['approved', 'declined'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid status']);
            break;
        }

        // Verify ownership
        $stmt = $conn->prepare("SELECT * FROM invitations WHERE id = ? AND receiver_id = ?");
        $stmt->bind_param("ii", $inviteId, $userId);
        $stmt->execute();
        $invite = $stmt->get_result()->fetch_assoc();

        if (!$invite) {
            echo json_encode(['success' => false, 'message' => 'Invite not found']);
            break;
        }

        $conn->begin_transaction();
        try {
            // Update invitation status
            $stmt = $conn->prepare("UPDATE invitations SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $inviteId);
            $stmt->execute();

            if ($status === 'approved') {
                // Fetch event details to get date
                $stmt = $conn->prepare("SELECT event_date FROM events WHERE id = ?");
                $stmt->bind_param("i", $invite['event_id']);
                $stmt->execute();
                $event = $stmt->get_result()->fetch_assoc();

                // Add to user_calendar
                $stmt = $conn->prepare("INSERT INTO user_calendar (user_id, event_id, scheduled_date, invited_by) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE invited_by = VALUES(invited_by)");
                $stmt->bind_param("iisi", $userId, $invite['event_id'], $event['event_date'], $invite['sender_id']);
                $stmt->execute();
            }

            $conn->commit();
            echo json_encode(['success' => true, 'message' => ($status === 'approved' ? 'Added to calendar' : 'Invite declined')]);
            logActivity($userId, 'respond_invite', ($status === 'approved' ? "Approved" : "Declined") . " invite " . $inviteId);
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['success' => false, 'message' => 'Transaction failed']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

$conn->close();
?>
