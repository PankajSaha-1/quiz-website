<?php
include 'db.php';

// Delete user
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  $conn->query("DELETE FROM users WHERE id = $id");
  header("Location: users.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin - User Details</title>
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
    .table thead {
      background-color: #0d6efd;
      color: white;
    }
    .btn-sm {
      font-size: 14px;
      padding: 4px 10px;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
     <!-- Sidebar -->
    <nav class="col-md-3 col-lg-2 sidebar d-flex flex-column p-0">
      <h4 class="text-center">🛠️ Admin Panel</h4>
      <a href="dashboard.php" >🏠 Dashboard</a>
      <a href="manage_q.php">📚 Manage Questions</a>
      <a href="user_details.php" class="bg-dark">👥 Users</a>
      <a href="messege.php">💬 Messages</a>
      <a href="logout.php">🚪 Logout</a>
    </nav>
    <!-- Main Content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
      <div class="dashboard-header">
        <h2>👥 User Details</h2>
        <p class="mb-0">List of all registered users</p>
      </div>

      <!-- Users Table -->
      <div class="card shadow-sm p-4">
        <table class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT id, name, email, created_at FROM users ORDER BY id DESC";
            $result = $conn->query($sql);
            $count = 1;
            if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                $created = date('d M Y, h:i A', strtotime($row['created_at']));
                echo "<tr>
                        <td>{$count}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>
                          <button class='btn btn-primary btn-sm' onclick=\"alert('Name: {$row['name']}\\nEmail: {$row['email']}\\nRegistered: {$created}');\">View</button>
                          <a href='?delete={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this user?');\" class='btn btn-danger btn-sm'>Delete</a>
                        </td>
                      </tr>";
                $count++;
              }
            } else {
              echo "<tr><td colspan='4' class='text-center text-muted'>No users found.</td></tr>";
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
