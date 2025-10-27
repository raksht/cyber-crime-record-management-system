<?php
include 'connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $report_id = $_POST['report_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE crimereports SET status=? WHERE report_id=?");
    $stmt->bind_param("si", $status, $report_id);

    if ($stmt->execute()) {
        echo "<script>alert('Status updated successfully!'); window.location.href='view_reports.php';</script>";
    } else {
        echo "<script>alert('Error updating status'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

