<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        die("User not logged in.");
    }

    $user_id = $_SESSION['user_id'];
    $topic = $_POST['topic'];

    $stmt = $conn->prepare("SELECT id, answer FROM questions WHERE topic = ?");
    $stmt->bind_param("s", $topic);
    $stmt->execute();
    $result = $stmt->get_result();

    $score = 0;
    $total = 0;

    while ($row = $result->fetch_assoc()) {
        $qid = $row['id'];
        $correct = $row['answer'];
        $user_answer = $_POST['q' . $qid] ?? null;

        if ($user_answer == $correct) {
            $score++;
        }

        $total++;
    }

    // ✅ Store in quiz_attempts table
    $insert = $conn->prepare("INSERT INTO quiz_attempts (user_id, topic, score, total) VALUES (?, ?, ?, ?)");
    $insert->bind_param("isii", $user_id, $topic, $score, $total);
    $insert->execute();
}
else {
    header("Location: main.php");
    exit();
}
?>

<!-- Show Result -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Result</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #e3f2fd;
      font-family: 'Poppins', sans-serif;
    }
    .result-box {
      max-width: 500px;
      background: white;
      margin: 80px auto;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="result-box">
    <h2 class="text-success">🎉 Your score is <?php echo $score; ?> out of <?php echo $total; ?></h2>
    <a href="main.php" class="btn btn-primary mt-4">Back to Home</a>
  </div>
</body>
</html>
