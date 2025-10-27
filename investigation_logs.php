<?php
session_start();
include 'connect.php';

if ($_SESSION['role'] !== 'Analyst' && $_SESSION['role'] !== 'Admin') {
    echo "<script>alert('Access denied'); window.location.href='dashboard.php';</script>";
    exit();
}

$sql = "SELECT il.log_id, il.report_id, u.username AS analyst, il.action_taken, il.log_date
        FROM investigationlogs il
        LEFT JOIN users u ON il.analyst_id = u.user_id
        ORDER BY il.log_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>📁 Investigation Logs</title>
    <style>
        body {
            background: #0f1724;
            color: #e6eef6;
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
        }
        h1 {
            color: #06b6d4;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #1a2233;
            border-radius: 12px;
            overflow: hidden;
        }
        th, td {
            padding: 14px;
            border-bottom: 1px solid #2d3b4e;
            text-align: left;
        }
        th {
            background-color: #06b6d4;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #1f2a3d;
        }
        a {
            display: inline-block;
            margin-top: 30px;
            color: #06b6d4;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>📁 Investigation Logs</h1>
    <table>
        <tr>
            <th>Log ID</th>
            <th>Report ID</th>
            <th>Analyst</th>
            <th>Action Taken</th>
            <th>Date</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['log_id'] ?></td>
            <td><?= $row['report_id'] ?></td>
            <td><?= $row['analyst'] ?? 'Unassigned' ?></td>
            <td><?= htmlspecialchars($row['action_taken']) ?></td>
            <td><?= $row['log_date'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="dashboard.php">← Back to Dashboard</a>
</body>
</html>
<?php $conn->close(); ?>

