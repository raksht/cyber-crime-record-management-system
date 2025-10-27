<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['Reporter', 'Analyst'])) {
    echo "<script>alert('Access denied'); window.location.href='login.html';</script>";
    exit();
}

$username = $_SESSION['username'] ?? 'User';
$role = $_SESSION['role'];

// Simulated avatar (replace with dynamic image if available)
$avatar = 'https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_960_720.png';

// Analyst stats
if ($role === 'Analyst') {
    $totalReports = $conn->query("SELECT COUNT(*) AS total FROM crimereports")->fetch_assoc()['total'];
    $underInvestigation = $conn->query("SELECT COUNT(*) AS total FROM crimereports WHERE status = 'Under Investigation'")->fetch_assoc()['total'];
    $resolved = $conn->query("SELECT COUNT(*) AS total FROM crimereports WHERE status = 'Resolved'")->fetch_assoc()['total'];
    $totalFeedback = $conn->query("SELECT COUNT(*) AS total FROM feedback")->fetch_assoc()['total'];
    $totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard — CyberCrime RMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: url('https://static.vecteezy.com/system/resources/previews/018/764/553/large_2x/digital-technology-secure-blue-background-concept-cyber-security-access-privacy-key-unlock-abstract-tech-innovation-future-data-crime-hacker-big-data-safe-network-connection-illustration-vector.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #e6eef6;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    .glass-panel {
      background: rgba(15, 23, 36, 0.7);
      backdrop-filter: blur(12px);
      padding: 40px;
      border-radius: 20px;
      max-width: 960px;
      width: 100%;
      box-shadow: 0 0 30px rgba(6,182,212,0.3);
      border: 1px solid rgba(255,255,255,0.1);
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .avatar-box {
      text-align: center;
      margin-bottom: 20px;
    }

    .avatar-box img {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      border: 2px solid #06b6d4;
      box-shadow: 0 0 10px rgba(6,182,212,0.4);
    }

    h1 {
      text-align: center;
      color: #06b6d4;
      margin-bottom: 10px;
      font-size: 28px;
    }

    p {
      text-align: center;
      font-size: 16px;
      color: #cbd5e1;
      margin-bottom: 30px;
    }

    h2 {
      text-align: center;
      color: #93c5fd;
      margin-top: 40px;
      font-size: 22px;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }

    .stat-box {
      background: rgba(45, 59, 78, 0.6);
      padding: 20px;
      border-radius: 16px;
      text-align: center;
      box-shadow: 0 0 12px rgba(6,182,212,0.2);
      transition: transform 0.3s;
    }

    .stat-box:hover {
      transform: translateY(-4px);
      box-shadow: 0 0 20px rgba(6,182,212,0.4);
    }

    .stat-box h3 {
      font-size: 30px;
      color: #06b6d4;
      margin-bottom: 8px;
    }

    .stat-box p {
      font-size: 14px;
      color: #cbd5e1;
    }

    .nav-links {
      margin-top: 40px;
      text-align: center;
    }

    .nav-links a {
      margin: 10px 14px;
      color: #06b6d4;
      text-decoration: none;
      font-weight: bold;
      font-size: 16px;
      display: inline-block;
      transition: color 0.3s;
    }

    .nav-links a:hover {
      text-decoration: underline;
      color: #0ea5e9;
    }

    @media (max-width: 600px) {
      .glass-panel {
        padding: 30px 20px;
      }

      h1 {
        font-size: 24px;
      }

      .stat-box h3 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>
  <div class="glass-panel">
    <div class="avatar-box">
      <img src="<?= $avatar ?>" alt="Profile Picture">
    </div>
    <h1>Welcome, <?= htmlspecialchars($username) ?>!</h1>
    <p>Role: <?= htmlspecialchars($role) ?></p>

    <?php if ($role === 'Analyst'): ?>
      <h2>📊 System Overview</h2>
      <div class="stats-grid">
        <div class="stat-box">
          <h3><?= $totalReports ?></h3>
          <p>Total Reports</p>
        </div>
        <div class="stat-box">
          <h3><?= $underInvestigation ?></h3>
          <p>Under Investigation</p>
        </div>
        <div class="stat-box">
          <h3><?= $resolved ?></h3>
          <p>Resolved Reports</p>
        </div>
        <div class="stat-box">
          <h3><?= $totalFeedback ?></h3>
          <p>Feedback Entries</p>
        </div>
        <div class="stat-box">
          <h3><?= $totalUsers ?></h3>
          <p>Registered Users</p>
        </div>
      </div>
      <div class="nav-links">
        <a href="analytics.php">📈 View Analytics</a>
        <a href="view_reports.php">📁 View Reports</a>
        <a href="log_action.html">📝 Log Action</a>
        <a href="logout.php">🚪 Logout</a>
      </div>
    <?php elseif ($role === 'Reporter'): ?>
      <div class="nav-links">
        <a href="index.html">📝 Submit Report</a>
        <a href="feedback.html">💬 Submit Feedback</a>
        <a href="evidence_form.html">📎 Submit Evidence</a>
        <a href="logout.php">🚪 Logout</a>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>

