<?php
session_start();
// Protect page
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Settings</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  * { box-sizing: border-box; margin:0; padding:0; font-family: 'Roboto', sans-serif; }
  body { display: flex; min-height: 100vh; background: #eef1f6; }

  /* Sidebar */
  .sidebar {
    width: 240px;
    background: #1e293b;
    color: #fff;
    display: flex;
    flex-direction: column;
    padding: 25px 0;
    box-shadow: 3px 0 10px rgba(0,0,0,0.1);
  }
  .sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 600;
    letter-spacing: 1px;
  }
  .sidebar a {
    display: block;
    padding: 12px 20px;
    color: #e2e8f0;
    text-decoration: none;
    margin: 5px 15px;
    border-radius: 6px;
    transition: 0.3s;
  }
  .sidebar a:hover,
  .sidebar a.active {
    background: #334155;
    color: #fff;
  }

  /* Main content */
  .main-content {
    flex-grow: 1;
    padding: 50px 30px;
  }
  h2.page-title {
    margin-bottom: 25px;
    color: #1e293b;
    font-size: 24px;
    font-weight: 600;
  }

  /* Settings form */
  .settings-form {
    background: #fff;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    max-width: 520px;
  }

  .input-group {
    position: relative;
    margin-bottom: 22px;
  }

  .settings-form label {
    display: block;
    margin-bottom: 6px;
    font-weight: 500;
    color: #374151;
  }

  .settings-form input {
    width: 100%;
    padding: 12px 44px 12px 14px;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    font-size: 15px;
    transition: 0.2s;
  }

  .settings-form input:focus {
    border-color: #2563eb;
    outline: none;
    box-shadow: 0 0 5px rgba(37,99,235,0.3);
  }

  .eye-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    font-size: 18px;
    cursor: pointer;
    transition: color 0.3s ease, transform 0.2s ease;
  }

  .eye-icon:hover {
    color: #2563eb;
    transform: translateY(-50%) scale(1.1);
  }

  .settings-form button {
    width: 100%;
    padding: 12px;
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.3s;
  }
  .settings-form button:hover {
    background: #1d4ed8;
  }

  /* Responsive */
  @media(max-width: 768px) {
    body { flex-direction: column; }
    .sidebar { width: 100%; flex-direction: row; overflow-x: auto; }
    .sidebar a { flex: 1; text-align: center; margin: 0; }
    .main-content { padding: 20px; }
    .settings-form { width: 100%; }
  }
</style>
</head>
<body>

  <!-- Sidebar -->
<div class="sidebar">
  <h2>Admin Panel</h2>
  <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
  <a href="submissions.php"><i class="fas fa-envelope"></i> Submissions</a>
  <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
  <a href="logout.php" id="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>


  <!-- Main content -->
  <div class="main-content">
    <h2 class="page-title">Update Admin Credentials</h2>
    <form class="settings-form" method="POST" action="update_settings.php">
      
      <label for="username">Admin Username</label>
      <div class="input-group">
        <input type="text" id="username" name="username" placeholder="Enter new username" required>
      </div>

      <label for="old_password">Old Password</label>
      <div class="input-group">
        <input type="password" id="old_password" name="old_password" placeholder="Enter current password" required>
        <i class="fa-solid fa-eye eye-icon" id="toggleOldPassword"></i>
      </div>

      <label for="new_password">New Password</label>
      <div class="input-group">
        <input type="password" id="new_password" name="new_password" placeholder="Enter new password" required>
        <i class="fa-solid fa-eye eye-icon" id="toggleNewPassword"></i>
      </div>

      <button type="submit">Update Settings</button>
    </form>
  </div>

<script>
  // Toggle Old Password
  const toggleOldPassword = document.querySelector("#toggleOldPassword");
  const oldPassword = document.querySelector("#old_password");
  toggleOldPassword.addEventListener("click", () => {
    const type = oldPassword.getAttribute("type") === "password" ? "text" : "password";
    oldPassword.setAttribute("type", type);
    toggleOldPassword.classList.toggle("fa-eye-slash");
  });

  // Toggle New Password
  const toggleNewPassword = document.querySelector("#toggleNewPassword");
  const newPassword = document.querySelector("#new_password");
  toggleNewPassword.addEventListener("click", () => {
    const type = newPassword.getAttribute("type") === "password" ? "text" : "password";
    newPassword.setAttribute("type", type);
    toggleNewPassword.classList.toggle("fa-eye-slash");
  });

  // Logout confirmation
  document.getElementById('logout-link').addEventListener('click', function(e) {
    e.preventDefault();
    if (confirm('Are you sure you want to logout?')) {
      window.location.href = "logout.php";
    }
  });
</script>

</body>
</html>
