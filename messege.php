<?php
// Database connection
include 'db.php';

// Fetch messages from the 'contact_messages' table
$sql = "SELECT * FROM contact_messages ORDER BY id DESC"; // Use the correct column (id)
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Review Management</title>
  <!-- ✅ Bootstrap 5.2.3 CSS -->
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



/* 


    .sidebar a:hover, .sidebar a.active, .sidebar a.bg-dark {
      background-color: #004494;
      color: #ffffff;
    }

    .main-content {
      margin-left: 250px;
      padding: 40px;
    }

    h2 {
      text-align: center;
      color: #0d6efd;
      margin-bottom: 30px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #ffffff;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }
    th, td {
      padding: 14px 16px;
      text-align: left;
      border-bottom: 1px solid #dee2e6;
    }
    th {
      background-color: #0d6efd;
      color:rgb(0, 0, 0);
      font-weight: 600;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
    tr:hover {
      background-color: #e9f2ff;
    } */
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
      <!-- Sidebar -->
    <nav class="col-md-3 col-lg-2 sidebar d-flex flex-column p-0">
      <h4 class="text-center">🛠️ Admin Panel</h4>
      <a href="dashboard.php"  >🏠 Dashboard</a>
      <a href="manage_q.php">📚 Manage Questions</a>
      <a href="user_details.php">👥 Users</a>
      <a href="messege.php" class="bg-dark">💬 Messages</a>
      <a href="logout.php">🚪 Logout</a>
    </nav>

     <!-- Main Content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
      <div class="dashboard-header">
    <h2>💬 Customer Messages</h2>
            <p class="mb-0">List of all customer messages</p>
    </div>
    
 <div class="card shadow-sm p-4">
        <table class="table table-bordered table-hover">
            <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Action</th> 
      </tr>
           </thead>
          <tbody>    
      <?php
      // Display the messages from the 'contact' table
      while($row = mysqli_fetch_assoc($result)) {
          $db_id = $row['id'];
          $db_name = $row['name'];
          $db_email = $row['email'];
          $db_message = $row['message'];

          echo "<tr>";
          echo "<td>$db_id</td>";
          echo "<td>$db_name</td>";
          echo "<td>$db_email</td>";
          echo "<td>$db_message</td>";
          echo "<td><a href='msg_delete.php?delete=$db_id' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure you want to delete this message?')\">Delete</a></td>";
          echo "</tr>";
      }
      ?>
      </tbody>
    </table>
  </div>
  </div>
</div>
</body>
</html>
