<?php
include 'db.php';

// Fetch topic from query parameter
$topic = isset($_GET['topic']) ? $_GET['topic'] : 'General';

$stmt = $conn->prepare("SELECT * FROM questions WHERE topic = ?");
$stmt->bind_param("s", $topic);
$stmt->execute();
$result = $stmt->get_result();

$questions = [];
while ($row = $result->fetch_assoc()) {
  $questions[] = $row;
}

$total_questions = count($questions);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quiz</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #f0f8ff, #e3f2fd);
    }
    .quiz-header {
      background-color: #ffffff;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      padding: 20px;
    }
    .card.quiz-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.05);
      transition: all 0.3s ease;
    }
    .card.quiz-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.1);
    }
    .submit-btn {
      width: 100%;
      padding: 12px;
      font-weight: 600;
      font-size: 18px;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <div class="quiz-header d-flex justify-content-between align-items-center">
    <h3 class="text-primary">🧠 Topic: <?php echo strtoupper($topic); ?></h3>
    <div>
      ⏰ Time Left: <span id="timer" class="badge bg-danger fs-5">30</span> sec
    </div>
  </div>

  <hr>

<form method="POST" action="submit_quiz.php">
  <input type="hidden" name="topic" value="<?php echo htmlspecialchars($topic); ?>">
  
  <?php
  // Display questions
  $topic = $_GET['topic'] ?? 'General';

  $stmt = $conn->prepare("SELECT * FROM questions WHERE topic = ?");
  $stmt->bind_param("s", $topic);
  $stmt->execute();
  $result = $stmt->get_result();

  $qno = 1;
  while ($row = $result->fetch_assoc()) {
    echo "<div class='card quiz-card mb-4'>";
    echo "<div class='card-body'>";
    echo "<h5 class='fw-bold mb-3'>Q{$qno}. {$row['question']}</h5>";

    for ($i = 1; $i <= 4; $i++) {
        $opt = htmlspecialchars($row["option$i"]);
        echo "
        <div class='form-check'>
            <input class='form-check-input' type='radio' name='q{$row['id']}' value='$i' id='q{$row['id']}opt$i'>
            <label class='form-check-label' for='q{$row['id']}opt$i'>$opt</label>
        </div>";
    }

    echo "</div></div>";
    $qno++;
  }
  ?>

  <button type="submit" class="btn btn-success submit-btn mt-4">Submit</button>
</form>
</div>

<script>
  let timer = 30;
  let timerSpan = document.getElementById("timer");
  let interval = setInterval(() => {
    timer--;
    timerSpan.textContent = timer;
    if (timer === 0) {
      clearInterval(interval);
      document.forms[0].submit();
    }
  }, 1000);
</script>
</body>
</html>
