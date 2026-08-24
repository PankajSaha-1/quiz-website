<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MCQ Master - Practice Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #dfe9f3, #ffffff);
      min-height: 100vh;
      transition: background 1s ease, color 1s ease;
    }

    body.dark-mode {
      background: linear-gradient(135deg, #2c2c2c, #3e3e3e);
      color: #f1f1f1;
    }

    .navbar {
      backdrop-filter: blur(12px);
    }

    .navbar-brand {
      font-weight: 700;
      letter-spacing: 1px;
      font-size: 1.5rem;
    }

    .topic-card {
      padding: 40px 20px;
      border-radius: 18px;
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    body.dark-mode .topic-card {
      background: rgba(60, 60, 60, 0.95);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .topic-card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
      cursor: pointer;
    }

    .topic-card h4 {
      font-weight: 600;
      font-size: 1.8rem;
    }

    .highlight {
      font-weight: 700;
      color: #0d6efd;
    }

    .btn-outline-light:hover {
      background-color: #ffffff !important;
      color: #0d6efd !important;
    }

    .section-title {
      font-weight: 700;
      font-size: 2.2rem;
      color: #212529;
      transition: color 1s ease;
    }

    body.dark-mode .section-title {
      color: #f1f1f1;
    }

    .mode-toggle {
      border: none;
      background: transparent;
      font-size: 1.5rem;
      color: white;
      cursor: pointer;
      margin-left: 15px;
      transition: color 1s ease;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">🎯 MCQ Master</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
      aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item me-2">
          <a class="btn btn-outline-light" href="contact.php">📩 Contact Us</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            🔐 Login
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="user_login.php">👤 User Login</a></li>
            <li><a class="dropdown-item" href="admin_login.php">🛠️ Admin Login</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <button class="mode-toggle" onclick="toggleDarkMode()" id="modeIcon">🌙</button>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="container py-5 text-center">
  <h2 class="mb-5 section-title">📘 Choose a <span class="highlight">Topic</span> to Start Practicing</h2>

  <div class="row justify-content-center g-4">
    <div class="col-md-4">
      <div class="card topic-card" onclick="handleCardClick('html')">
        <div class="card-body">
          <h4 class="text-primary">🧱 HTML</h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card topic-card" onclick="handleCardClick('css')">
        <div class="card-body">
          <h4 class="text-success">🎨 CSS</h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card topic-card" onclick="handleCardClick('js')">
        <div class="card-body">
          <h4 class="text-danger">📜 JavaScript</h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card topic-card" onclick="handleCardClick('gk')">
        <div class="card-body">
          <h4 class="text-info">🌍 G K</h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card topic-card" onclick="handleCardClick('aptitude')">
        <div class="card-body">
          <h4 class="text-warning">🧠 Aptitude</h4>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function handleCardClick(topic) {
    if (topic === 'gk' || topic === 'aptitude') {
      alert("🚧 Coming Soon! Stay tuned.");
      return;
    }

    const isLoggedIn = false; // Replace with real session check
    if (!isLoggedIn) {
      alert("🚫 Please login first to access quizzes.");
    } else {
      window.location.href = `quiz.php?topic=${topic}`;
    }
  }

  function toggleDarkMode() {
    const body = document.body;
    const icon = document.getElementById('modeIcon');
    body.classList.toggle('dark-mode');
    icon.textContent = body.classList.contains('dark-mode') ? '☀️' : '🌙';
  }
</script>
</body>
</html>
