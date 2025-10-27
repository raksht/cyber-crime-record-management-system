<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Login required'); window.location.href='login.html';</script>";
    exit();
}

$report_id = $_GET['report_id'];
$stmt = $conn->prepare("SELECT evidence_type, evidence_link, uploaded_at FROM evidence WHERE report_id = ?");
$stmt->bind_param("i", $report_id);
$stmt->execute();
$stmt->bind_result($type, $link, $time);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Evidence</title>
    <style>
        body { background: #0f1724; color: #e6eef6; font-family: Arial, sans-serif; padding: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #2d3b4e; text-align: left; }
        th { background-color: #06b6d4; color: white; }
        tr:nth-child(even) { background-color: #1a2233; }
        a { color: #06b6d4; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Evidence for Report #<?= $report_id ?></h1>
    <table>
        <tr><th>Type</th><th>Link</th><th>Uploaded At</th></tr>
        <?php while ($stmt->fetch()): ?>
        <tr>
            <td><?= $type ?></td>
            <td><a href="<?= $link ?>" target="_blank">View</a></td>
            <td><?= $time ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="dashboard.php">← Back to Dashboard</a>

