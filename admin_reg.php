<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register - MCQ Master</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #f0f8ff, #e3f2fd);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .register-card {
      width: 100%;
      max-width: 450px;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      background: #ffffff;
      padding: 30px;
    }
    .register-card h3 {
      font-weight: 600;
      color: #0d6efd;
      margin-bottom: 24px;
      text-align: center;
    }
    .form-control {
      border-radius: 12px;
    }
    .btn-register {
      border-radius: 12px;
      padding: 10px;
      font-weight: 600;
    }
  </style>
</head>
<body>

<div class="register-card">
  <h3>📝 Create Your Account</h3>
  <form action="" method="POST">
    <div class="mb-3">
      <label for="name" class="form-label">Full Name</label>
      <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email address</label>
      <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" id="password" name="password" placeholder="Create a password" required>
    </div>
    <div class="mb-3">
      <label for="re_pass" class="form-label">Confirm Password</label>
      <input type="password" class="form-control" id="re_pass" name="re_pass" placeholder="Confirm your password" required>
    </div>
    <button type="submit" class="btn btn-success btn-register w-100">Register</button>
  
  <p class="text-center mt-3 mb-0">Already have an account? <a href="admin_login.php">Login</a></p>
  </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $re_pass = $_POST["re_pass"];

        if ($password === $re_pass) {
            if (!empty($name) && !empty($email) && !empty($password)) {
                $sql = "INSERT INTO admin (name, email, password) VALUES ('$name', '$email', '$password')";
                if ($conn->query($sql) === TRUE) {
                    echo "<hr><h5 class='text-success'>Registration Successful! Redirecting...</h5>";
                    echo "<script>setTimeout(() => window.location.href='dashboard.php', 2000);</script>";
                } else {
                    echo "<hr><h5 class='text-danger'>Error: " . $conn->error . "</h5>";
                }
            } else {
                echo "<hr><h5 class='text-danger'>All fields are required!</h5>";
            }
        } else {
            echo "<hr><h5 class='text-danger'>Passwords do not match!</h5>";
        }

        $conn->close();
    }
    ?>
</div>

</body>
</html>
