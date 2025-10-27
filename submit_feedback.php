<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');
session_start();
include 'connect.php';

// TEMP: hardcoded user_id for testing
$user_id = 3;

$report_id = isset($_POST['report_id']) ? intval($_POST['report_id']) : 0;
$comments = trim($_POST['comments'] ?? '');
$rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;

// Validate input
if (!$report_id || empty($comments) || $rating < 1 || $rating > 10) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid input.']);
    exit;
}

// Check if report exists
$check = $conn->prepare("SELECT report_id FROM crimereports WHERE report_id = ?");
$check->bind_param("i", $report_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Report ID not found.']);
    exit;
}
$check->close();

// Insert feedback
$stmt = $conn->prepare("INSERT INTO feedback (user_id, report_id, comments, rating) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Prepare failed: ' . $conn->error]);
    exit;
}
$stmt->bind_param("iisi", $user_id, $report_id, $comments, $rating);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => '✅ Feedback submitted!']);
} else {
    echo json_encode(['status' => 'error', 'message' => '❌ Insert failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>



