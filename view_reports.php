<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['Admin', 'Police', 'Analyst'])) {
    header("Location: login.html");
    exit();
}

$role = $_SESSION['role'];

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['report_id'], $_POST['new_status'])) {
    $report_id = $_POST['report_id'];
    $new_status = $_POST['new_status'];

    $update = $conn->prepare("UPDATE crimereports SET status = ? WHERE report_id = ?");
    $update->bind_param("si", $new_status, $report_id);
    $update->execute();
    $update->close();
}

// Fetch reports
$query = "SELECT report_id, title, category, location, status, date_reported FROM crimereports ORDER BY date_reported DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View Reports — CyberCrime RMS</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: url('https://static.vecteezy.com/system/resources/previews/018/764/553/large_2x/digital-technology-secure-blue-background-concept-cyber-security-access-privacy-key-unlock-abstract-tech-innovation-future-data-crime-hacker-big-data-safe-network-connection-illustration-vector.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #e6eef6;
      padding: 40px;
    }

    .glass-panel {
      background: rgba(15, 23, 36, 0.7);
      backdrop-filter: blur(12px);
      padding: 30px;
      border-radius: 16px;
      max-width: 960px;
      margin: auto;
      box-shadow: 0 0 30px rgba(6,182,212,0.3);
      border: 1px solid rgba(255,255,255,0.1);
    }

    h2 {
      text-align: center;
      color: #06b6d4;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: rgba(45, 59, 78, 0.6);
      border-radius: 12px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 16px;
      text-align: left;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    th {
      background-color: rgba(6,182,212,0.2);
      color: #06b6d4;
    }

    td {
      color: #e6eef6;
    }

    tr:hover {
      background-color: rgba(255,255,255,0.05);
    }

    select {
      padding: 6px;
      border-radius: 6px;
      border: none;
      background: #1e293b;
      color: #e6eef6;
    }

    .status-form {
      display: flex;
      gap: 8px;
      align-items: center;
    }

    .status-form button {
      padding: 6px 12px;
      background: #06b6d4;
      color: #0f1724;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s;
    }

    .status-form button:hover {
      background: #0ea5e9;
    }

    .back-link {
      display: block;
      margin-top: 20px;
      text-align: center;
      color: #06b6d4;
      font-weight: 600;
      text-decoration: none;
    }

    .back-link:hover {
      text-decoration: underline;
      color: #0ea5e9;
    }
  </style>
</head>
<body>
  <div class="glass-panel">
    <h2>📁 Submitted CyberCrime Reports</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Category</th>
        <th>Location</th>
        <th>Status</th>
        <th>Date</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['report_id']) ?></td>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= htmlspecialchars($row['category']) ?></td>
        <td><?= htmlspecialchars($row['location']) ?></td>
        <td>
          <?php if ($role === 'Analyst'): ?>
            <form method="POST" class="status-form">
              <input type="hidden" name="report_id" value="<?= $row['report_id'] ?>">
              <select name="new_status">
                <option value="Pending" <?= $row['status'] === 'Pending' ? 'selected' : '' ?>>🟡 Pending</option>
                <option value="Under Investigation" <?= $row['status'] === 'Under Investigation' ? 'selected' : '' ?>>🔍 Under Investigation</option>
                <option value="Resolved" <?= $row['status'] === 'Resolved' ? 'selected' : '' ?>>✅ Resolved</option>
                <option value="Rejected" <?= $row['status'] === 'Rejected' ? 'selected' : '' ?>>❌ Rejected</option>
              </select>
              <button type="submit">Update</button>
            </form>
          <?php else: ?>
            <?= htmlspecialchars($row['status']) ?>
          <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($row['date_reported']) ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
  </div>
</body>
</html>

