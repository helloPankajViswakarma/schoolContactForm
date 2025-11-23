<?php
// logout.php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Optional: redirect after 3 seconds
$redirect_url = "admin_login.php";
$redirect_delay = 3;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Logout - Admin Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
<style>
  body {
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
    text-align: center;
  }

  .logout-container {
    background: rgba(255,255,255,0.1);
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    max-width: 400px;
    width: 90%;
  }

  h2 {
    font-size: 28px;
    margin-bottom: 20px;
  }

  p {
    font-size: 16px;
    margin-bottom: 30px;
  }

  .login-link {
    display: inline-block;
    padding: 12px 25px;
    background: #fff;
    color: #667eea;
    font-weight: 500;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
  }

  .login-link:hover {
    background: #f2f2f2;
    color: #764ba2;
  }
</style>
<script>
  // Redirect after delay
  setTimeout(() => {
    window.location.href = "<?= $redirect_url ?>";
  }, <?= $redirect_delay * 2000 ?>);
</script>
</head>
<body>
  <div class="logout-container">
    <h2>✅ You have been logged out</h2>
    <p>Redirecting to login page in <?= $redirect_delay ?> seconds...</p>
    <a class="login-link" href="<?= $redirect_url ?>">Go to Login Now</a>
  </div>
</body>
</html>
