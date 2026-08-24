<?php
include 'db.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'] ?? '';
  $email = $_POST['email'] ?? '';
  $message = $_POST['message'] ?? '';

  if (!empty($name) && !empty($email) && !empty($message)) {
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);
    if ($stmt->execute()) {
      $msg = '<div class="alert alert-success mt-3">✅ Thank you for contacting us!</div>';
    } else {
      $msg = '<div class="alert alert-danger mt-3">❌ Failed to submit. Try again later.</div>';
    }
  } else {
    $msg = '<div class="alert alert-warning mt-3">⚠️ Please fill all fields.</div>';
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #f0f8ff, #e3f2fd);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .contact-card {
      background: #ffffff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 600px;
    }
    .contact-card h3 {
      color: #0d6efd;
      margin-bottom: 25px;
      font-weight: 600;
    }
    .form-control {
      border-radius: 12px;
    }
    .btn-send {
      width: 100%;
      padding: 12px;
      font-weight: 600;
      border-radius: 12px;
    }
    .btn-back {
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<div class="contact-card">
  <h3>📬 Contact Us</h3>

  <!-- Back Button -->
  <a href="try.php" class="btn btn-secondary btn-back">🔙 Back</a>

  <form method="POST" action="">
    <div class="mb-3">
      <label for="name" class="form-label">Full Name</label>
      <input type="text" class="form-control" name="name" id="name" placeholder="Enter your full name" required>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" required>
    </div>
    <div class="mb-3">
      <label for="message" class="form-label">Message</label>
      <textarea class="form-control" name="message" id="message" rows="5" placeholder="Type your message..." required></textarea>
    </div>
    <button type="submit" class="btn btn-primary btn-send">Send Message</button>
    <?= $msg ?>
  </form>
</div>

</body>
</html>
