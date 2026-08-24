<?php
include 'db.php';

// Count total active users
$result = $conn->query("SELECT COUNT(*) AS users FROM users");
$row = $result->fetch_assoc();
$active_users = $row['users'];

// Quiz attempts for last 7 days
$quiz_labels = [];
$quiz_data = [];
$avg_scores = [];

for ($i = 6; $i >= 0; $i--) {
  $date = date('Y-m-d', strtotime("-$i days"));
  $quiz_labels[] = date('D', strtotime($date));

  // Total attempts
  $stmt = $conn->prepare("SELECT COUNT(*) AS total, AVG(score) AS average FROM quiz_attempts WHERE DATE(attempt_time) = ?");
  $stmt->bind_param("s", $date);
  $stmt->execute();
  $res = $stmt->get_result()->fetch_assoc();

  $quiz_data[] = $res['total'];
  $avg_scores[] = round($res['average'], 2) ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard - MCQ Master</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
 

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }
    .sidebar {
      background-color: #0056b3;
      min-height: 100vh;
    }
    .sidebar a {
      color: white;
      padding: 15px 20px;
      display: block;
      text-decoration: none;
      font-size: 16px;
    }
    .sidebar a:hover {
      background-color: #004494;
    }
    .sidebar h4 {
      color: white;
      padding: 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }
    .dashboard-header {
      background: linear-gradient(to right, #0d6efd, #66b2ff);
      color: white;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 30px;
    }
    .stats-box, .chart-box {
      background: white;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      margin-bottom: 20px;
      height: 200px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-3 col-lg-2 sidebar d-flex flex-column p-0">
      <h4 class="text-center">🛠️ Admin Panel</h4>
      <a href="dashboard.php" class="bg-dark">🏠 Dashboard</a>
      <a href="manage_q.php">📚 Manage Questions</a>
      <a href="user_details.php">👥 Users</a>
      <a href="messege.php">💬 Messages</a>
      <a href="logout.php">🚪 Logout</a>
    </nav>

    <!-- Main Content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
      <div class="dashboard-header">
        <h2>Welcome back, Admin!</h2>
        <p class="mb-0">Monitor system activity and performance</p>
      </div>

      <!-- Active Users -->
      <div class="row">
        <div class="col-md-6">
          <div class="stats-box">
            <h5>👥 Active Users</h5>
            <h2 class="text-primary"><?php echo $active_users; ?></h2>
            <p class="text-muted mb-0">Currently registered users</p>
          </div>
        </div>
      </div>

      <!-- Quiz Attempts Chart -->
      <div class="row">
        <div class="col-md-6">
          <div class="chart-box">
            <h5 class="mb-3">📊 Quiz Attempts (Last 7 Days)</h5>
            <canvas id="quizChart" height="100"></canvas>
          </div>
        </div>
      </div>

      <h5 class="mt-4">🧑‍💻 Latest Quiz Participants</h5>
<ul class="list-group">
<?php
$res = $conn->query("SELECT users.name, qa.score, qa.topic, qa.attempt_time 
                     FROM quiz_attempts qa 
                     JOIN users ON qa.user_id = users.id 
                     ORDER BY qa.attempt_time DESC LIMIT 5");
while ($row = $res->fetch_assoc()) {
  echo "<li class='list-group-item'>
          <strong>{$row['name']}</strong> scored {$row['score']} on <em>{$row['topic']}</em> 
          <span class='text-muted float-end'>".date('d M Y, h:i A', strtotime($row['attempt_time']))."</span>
        </li>";
}
?>
</ul>


    </main>





  </div>
</div>




<!-- Chart.js Script -->
<script>
  const ctx = document.getElementById('quizChart').getContext('2d');
  const quizChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: <?php echo json_encode($quiz_labels); ?>,
      datasets: [
        {
          label: 'Attempts',
          data: <?php echo json_encode($quiz_data); ?>,
          backgroundColor: '#0d6efd',
          yAxisID: 'y'
        },
        {
          label: 'Average Score',
          data: <?php echo json_encode($avg_scores); ?>,
          type: 'line',
          borderColor: '#ff6384',
          backgroundColor: '#ff6384',
          yAxisID: 'y1',
          tension: 0.3
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        title: {
          display: true,
          text: 'Quiz Attempts and Average Score (Last 7 Days)',
          color: '#000',
          font: {
            size: 18
          }
        },
        tooltip: {
          mode: 'index',
          intersect: false
        },
        legend: {
          position: 'top'
        }
      },
      interaction: {
        mode: 'index',
        intersect: false
      },
      scales: {
        y: {
          beginAtZero: true,
          position: 'left',
          title: {
            display: true,
            text: 'Attempts'
          }
        },
        y1: {
          beginAtZero: true,
          position: 'right',
          grid: {
            drawOnChartArea: false
          },
          title: {
            display: true,
            text: 'Avg Score'
          }
        }
      }
    }
  });
</script>


</body>
</html>