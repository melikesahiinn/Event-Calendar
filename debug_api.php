<?php
// Test script to debug api/events.php output for user_id=1
require_once 'db.php';

session_start();
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';

$_GET['user_id'] = 1;
$_GET['action'] = 'list';

ob_start();
include 'api/events.php';
$output = ob_get_clean();

file_put_contents('debug_api_output.json', $output);
echo "API output saved to debug_api_output.json\n";
?>
