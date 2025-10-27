<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');
session_start();
include 'connect.php';

// TEMP: hardcoded reporter_id for testing
$reporter_id = 3;

$title = $_POST['title'] ?? '';
$desc = $_POST['description'] ?? '';
$category = $_POST['category'] ?? '';
$location = $_POST['location'] ?? '';

// Validate input
if (!$title || !$desc || !$category || !$location) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
    exit;
}

// Optional: check if reporter exists
$check = $conn->prepare("SELECT user_id FROM users WHERE user_id = ?");
$check->bind_param("i", $reporter_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Reporter ID not found.']);
    exit;
}
$check->close();

// Insert report
$stmt = $conn->prepare("INSERT INTO crimereports (reporter_id, title, description, category, location) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Prepare failed: ' . $conn->error]);
    exit;
}
$stmt->bind_param("issss", $reporter_id, $title, $desc, $category, $location);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Report submitted successfully!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Insert failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>


