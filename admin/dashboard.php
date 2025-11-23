<?php
include '../db.php';
$result = $conn->query("SELECT * FROM submissions ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { box-sizing: border-box; margin:0; padding:0; font-family: 'Roboto', sans-serif; }
    body { display: flex; min-height: 100vh; background: #f4f6f8; }
    
    /* Sidebar */
    .sidebar {
      width: 220px;
      background: #2c3e50;
      color: #fff;
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      padding: 20px 0;
    }
    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 500;
      font-size: 22px;
    }
    .sidebar a {
      display: flex;
      align-items: center;
      padding: 12px 20px;
      color: #fff;
      text-decoration: none;
      margin: 5px 10px;
      border-radius: 6px;
      transition: 0.3s;
      font-size: 15px;
    }
    .sidebar a i {
      margin-right: 10px;
      width: 18px;
      text-align: center;
    }
    .sidebar a:hover {
      background: #34495e;
    }

    /* Main content */
    .main-content {
      flex-grow: 1;
      padding: 30px;
      overflow-x: auto;
    }
    h2.page-title {
      margin-bottom: 20px;
      color: #333;
    }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 15px 10px;
      text-align: left;
    }
    th {
      background: #3498db;
      color: #fff;
    }
    tr:nth-child(even) { background: #f9f9f9; }
    tr:hover { background: #e8f0fe; }

    .button {
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 0.85em;
      margin-right: 5px;
      color: #fff;
    }
    .delete-button { background: #e74c3c; }
    .edit-button { background: #27ae60; }
    .save-button { background: #2980b9; display: none; }
    .cancel-button { background: #7f8c8d; display: none; }
    .status { font-size: 0.85em; color: green; margin-top: 5px; }

    /* Responsive */
    @media(max-width: 768px) {
      body { flex-direction: column; }
      .sidebar { width: 100%; flex-direction: row; overflow-x: auto; }
      .sidebar a { flex: 1; text-align: center; margin: 0; justify-content: center; }
      .sidebar a i { margin: 0 5px 0 0; }
      .main-content { padding: 15px; }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php"><i class="fas fa-home"></i>Dashboard</a>
    <a href="submissions.php" class="active"><i class="fas fa-envelope"></i>Submissions</a>
    <a href="settings.php"><i class="fas fa-cog"></i>Settings</a>
    <a href="logout.php" id="logout-link"><i class="fas fa-sign-out-alt"></i>Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h2 class="page-title">Contact Form Submissions</h2>

    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>

      <?php while ($row = $result->fetch_assoc()) { ?>
      <tr data-id="<?= $row['id'] ?>">
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['subject']) ?></td>
        <td><?= htmlspecialchars($row['message']) ?></td>
        <td><?= $row['created_at'] ?></td>
        <td>
          <button class="button delete-button" onclick="if(confirm('Are you sure?')) window.location='delete.php?id=<?= $row['id'] ?>'">Delete</button>
        </td>
      </tr>
      <?php } ?>

    </table>
  </div>

<script>
  // Logout confirmation
  document.getElementById('logout-link').addEventListener('click', function(e) {
    e.preventDefault();
    if(confirm("Are you sure you want to logout?")) {
      window.location.href = "logout.php";
    }
  });
</script>

</body>
</html>
