<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Questions - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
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
    .form-control, .btn {
      border-radius: 10px;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-3 col-lg-2 sidebar d-flex flex-column p-0">
      <h4 class="text-center">🛠️ Admin Panel</h4>
      <a href="dashboard.php">🏠 Dashboard</a>
      <a href="ad_manage_q.php" class="bg-dark">📚 Manage Questions</a>
      <a href="user_details.php">👥 Users</a>
      <a href="#">⚙️ Settings</a>
      <a href="logout.php">🚪 Logout</a>
    </nav>

    <!-- Main Content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
      <div class="dashboard-header">
        <h2>📚 Manage Questions</h2>
        <p class="mb-0">Add new MCQs and manage your question bank</p>
      </div>

      <!-- Question Form -->
      <div class="card p-4 mb-4">
        <form action="" method="POST">
          <div class="mb-3">
            <label for="topic" class="form-label">Topic</label>
            <input type="text" class="form-control" id="topic" name="topic" required>
          </div>
          <div class="mb-3">
            <label for="question" class="form-label">Question</label>
            <textarea class="form-control" id="question" name="question" rows="2" required></textarea>
          </div>
          <div class="mb-3 row">
            <div class="col">
              <label for="option1" class="form-label">Option 1</label>
              <input type="text" class="form-control" id="option1" name="option1" required>
            </div>
            <div class="col">
              <label for="option2" class="form-label">Option 2</label>
              <input type="text" class="form-control" id="option2" name="option2" required>
            </div>
          </div>
          <div class="mb-3 row">
            <div class="col">
              <label for="option3" class="form-label">Option 3</label>
              <input type="text" class="form-control" id="option3" name="option3" required>
            </div>
            <div class="col">
              <label for="option4" class="form-label">Option 4</label>
              <input type="text" class="form-control" id="option4" name="option4" required>
            </div>
          </div>
          <div class="mb-3">
            <label for="answer" class="form-label">Correct Answer (1-4)</label>
            <input type="number" min="1" max="4" class="form-control" id="answer" name="answer" required>
          </div>
          <button type="submit" class="btn btn-success">➕ Add Question</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
          $topic = $_POST['topic'];
          $question = $_POST['question'];
          $option1 = $_POST['option1'];
          $option2 = $_POST['option2'];
          $option3 = $_POST['option3'];
          $option4 = $_POST['option4'];
          $answer = $_POST['answer'];

          $stmt = $conn->prepare("INSERT INTO questions (topic, question, option1, option2, option3, option4, answer) VALUES (?, ?, ?, ?, ?, ?, ?)");
          $stmt->bind_param("ssssssi", $topic, $question, $option1, $option2, $option3, $option4, $answer);
          if ($stmt->execute()) {
            echo "<div class='mt-3 alert alert-success'>Question added successfully!</div>";
          } else {
            echo "<div class='mt-3 alert alert-danger'>Error: " . $stmt->error . "</div>";
          }
        }
        ?>
      </div>

      <!-- Show All Questions -->
      <div class="card p-4">
        <h5 class="mb-3">📝 Question Bank</h5>
        <table class="table table-bordered table-striped">
          <thead class="table-primary">
            <tr>
              <th>#</th>
              <th>Topic</th>
              <th>Question</th>
              <th>Correct Answer</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = $conn->query("SELECT * FROM questions ORDER BY id DESC");
            $count = 1;
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$count}</td>
                      <td>{$row['topic']}</td>
                      <td>{$row['question']}</td>
                      <td>Option {$row['answer']}</td>
                    </tr>";
              $count++;
            }
            ?>
          </tbody>
        </table>
      </div>

    </main>
  </div>
</div>

</body>
</html>
