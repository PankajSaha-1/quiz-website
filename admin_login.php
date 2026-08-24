<?php
include 'db.php'; 
session_start();  
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - MCQ Master</title>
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
    .login-card {
      width: 100%;
      max-width: 400px;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      background: #ffffff;
      padding: 30px;
    }
    .login-card h3 {
      font-weight: 600;
      color: #0d6efd;
      margin-bottom: 24px;
      text-align: center;
    }
    .form-control {
      border-radius: 12px;
    }
    .btn-login {
      border-radius: 12px;
      padding: 10px;
      font-weight: 600;
    }
  </style>
</head>
<body>

<div class="login-card">
  <h3>🔐 Admin Login to MCQ Master</h3>
  <form action="" method="POST">
    <div class="mb-3">
      <label for="email" class="form-label">Email address</label>
      <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
    </div>
    <button type="submit" class="btn btn-primary btn-login w-100">Login</button>

  <p class="text-center mt-3 mb-0">Don't have an account? <a href="admin_reg.php">Register</a></p>
  </form>


    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM admin WHERE email='$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ($password === $row["password"]) {
                $_SESSION["id"] = $row["id"];
                $_SESSION["name"] = $row["name"];
                $_SESSION["email"] = $row["email"];
                echo "<hr><h5 class='text-success'>Login Successful! Welcome, {$_SESSION['name']}</h5>";
                echo "<script>setTimeout(() => window.location.href = 'dashboard.php', 2000);</script>";
            } else {
                echo "<hr><h5 class='text-danger'>Invalid password!</h5>";
            }
        } else {
            echo "<hr><h5 class='text-danger'>Email not found!</h5>";
        }

        $conn->close();
    }
    ?>
 </div>
</body>
</html>
