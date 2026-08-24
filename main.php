<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MCQ Practice Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #f8f9fa, #e3f2fd);
    }
    .topic-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      padding: 40px 20px;
      border-radius: 20px;
    }
    .topic-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }
    .navbar-brand {
      font-weight: 600;
      letter-spacing: 1px;
    }
    .card-body h4 {
      font-size: 28px;
      font-weight: 600;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container">
    <a class="navbar-brand" href="#">🎯 MCQ Master</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="logout.php" role="button" aria-expanded="false">
            🔐 Logout
          </a>
     
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="container mt-5 text-center">
  <h2 class="mb-5 text-primary fw-bold">Select a Topic to Start Practicing</h2>

  <div class="row justify-content-center g-4">
    <div class="col-md-4">
      <a href="quiz.php?topic=html" class="text-decoration-none">
        <div class="card topic-card border-0 shadow bg-white">
          <div class="card-body">
            <h4 class="text-primary">🧱 HTML</h4>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="quiz.php?topic=css" class="text-decoration-none">
        <div class="card topic-card border-0 shadow bg-white">
          <div class="card-body">
            <h4 class="text-success">🎨 CSS</h4>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="quiz.php?topic=js" class="text-decoration-none">
        <div class="card topic-card border-0 shadow bg-white">
          <div class="card-body">
            <h4 class="text-danger">📜 JavaScript</h4>
          </div>
        </div>
      </a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
