<?php
session_start();
include 'connect.php';

if ($_SESSION['role'] !== 'Analyst' && $_SESSION['role'] !== 'Admin') {
    echo "<script>alert('Access denied'); window.location.href='dashboard.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $report_id = $_POST['report_id'];
    $action = trim($_POST['action_taken']);
    $analyst_id = $_SESSION['user_id'];

    if (empty($report_id) || empty($action)) {
        echo "<script>alert('Please fill all fields.'); window.history.back();</script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO investigationlogs (report_id, analyst_id, action_taken) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $report_id, $analyst_id, $action);

    if ($stmt->execute()) {
        echo "<script>alert('Log submitted successfully!'); window.location.href='investigation_logs.php';</script>";
    } else {
        echo "<script>alert('Error submitting log.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

