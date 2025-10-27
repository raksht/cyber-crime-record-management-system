<?php
session_start();
include 'connect.php';
if ($_SESSION['role'] !== 'Reporter') {
    echo "<script>alert('Access denied'); window.location.href='dashboard.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $report_id = $_POST['report_id'];
    $type = $_POST['evidence_type'];
    $link = $_POST['evidence_link'];

    $stmt = $conn->prepare("INSERT INTO evidence (report_id, evidence_type, evidence_link) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $report_id, $type, $link);

    if ($stmt->execute()) {
        echo "<script>alert('Evidence submitted successfully'); window.location.href='view_reports.php';</script>";
    } else {
        echo "<script>alert('Error submitting evidence'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

