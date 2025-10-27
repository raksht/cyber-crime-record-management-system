<?php
session_start();
include 'connect.php';

if ($_SESSION['role'] !== 'Analyst' && $_SESSION['role'] !== 'Admin') {
    echo "<script>alert('Access denied'); window.location.href='dashboard.php';</script>";
    exit();
}

// Fetch reports by category
$categoryData = $conn->query("SELECT category, COUNT(*) AS total FROM crimereports GROUP BY category");
$categories = []; $categoryCounts = [];
while ($row = $categoryData->fetch_assoc()) {
    $categories[] = $row['category'];
    $categoryCounts[] = $row['total'];
}

// Fetch reports by location
$locationData = $conn->query("SELECT location, COUNT(*) AS total FROM crimereports GROUP BY location");
$locations = []; $locationCounts = [];
while ($row = $locationData->fetch_assoc()) {
    $locations[] = $row['location'];
    $locationCounts[] = $row['total'];
}

// Reports over time
$timeData = $conn->query("SELECT DATE(date_reported) AS report_date, COUNT(*) AS total FROM crimereports GROUP BY report_date");
$dates = []; $dateCounts = [];
while ($row = $timeData->fetch_assoc()) {
    $dates[] = $row['report_date'];
    $dateCounts[] = $row['total'];
}

// Feedback ratings
$ratingData = $conn->query("SELECT rating, COUNT(*) AS total FROM feedback GROUP BY rating");
$ratings = []; $ratingCounts = [];
while ($row = $ratingData->fetch_assoc()) {
    $ratings[] = "⭐ " . $row['rating'];
    $ratingCounts[] = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>CyberCrime Analytics</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
      max-width: 1200px;
      margin: auto;
      box-shadow: 0 0 30px rgba(6,182,212,0.3);
      border: 1px solid rgba(255,255,255,0.1);
    }

    h1 {
      text-align: center;
      color: #06b6d4;
      margin-bottom: 40px;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 30px;
    }

    .card {
      background: rgba(45, 59, 78, 0.6);
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(6,182,212,0.2);
    }

    .card h2 {
      margin-bottom: 20px;
      color: #93c5fd;
      font-size: 18px;
      text-align: center;
    }

    canvas {
      background: #0f1724;
      border-radius: 8px;
      padding: 10px;
    }

    a {
      display: block;
      margin-top: 40px;
      text-align: center;
      color: #06b6d4;
      text-decoration: none;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
      color: #0ea5e9;
    }
  </style>
</head>
<body>
  <div class="glass-panel">
    <h1>📊 CyberCrime Analytics Dashboard</h1>
    <div class="grid">
      <div class="card">
        <h2>Reports by Category</h2>
        <canvas id="categoryChart"></canvas>
      </div>
      <div class="card">
        <h2>Reports by Location</h2>
        <canvas id="locationChart"></canvas>
      </div>
      <div class="card">
        <h2>Reports Over Time</h2>
        <canvas id="timeChart"></canvas>
      </div>
      <div class="card">
        <h2>Feedback Ratings</h2>
        <canvas id="ratingChart"></canvas>
      </div>
    </div>
    <a href="dashboard.php">← Back to Dashboard</a>
  </div>

  <script>
    new Chart(document.getElementById('categoryChart'), {
      type: 'bar',
      data: {
        labels: <?= json_encode($categories) ?>,
        datasets: [{
          label: 'Reports',
          data: <?= json_encode($categoryCounts) ?>,
          backgroundColor: '#06b6d4'
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } }
      }
    });

    new Chart(document.getElementById('locationChart'), {
      type: 'doughnut',
      data: {
        labels: <?= json_encode($locations) ?>,
        datasets: [{
          label: 'Location',
          data: <?= json_encode($locationCounts) ?>,
          backgroundColor: ['#06b6d4','#3b82f6','#10b981','#f59e0b','#ef4444']
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
      }
    });

    new Chart(document.getElementById('timeChart'), {
      type: 'line',
      data: {
        labels: <?= json_encode($dates) ?>,
        datasets: [{
          label: 'Reports Over Time',
          data: <?= json_encode($dateCounts) ?>,
          borderColor: '#06b6d4',
          backgroundColor: 'rgba(6,182,212,0.2)',
          fill: true,
          tension: 0.3
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } }
      }
    });

    new Chart(document.getElementById('ratingChart'), {
      type: 'polarArea',
      data: {
        labels: <?= json_encode($ratings) ?>,
        datasets: [{
          label: 'Feedback',
          data: <?= json_encode($ratingCounts) ?>,
          backgroundColor: ['#10b981','#3b82f6','#f59e0b','#ef4444','#8b5cf6']
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
      }
    });
  </script>
</body>
</html>


