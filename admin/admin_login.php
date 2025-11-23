<?php
session_start();
include "db.php"; // DB connection

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Fetch admin user
    $sql = "SELECT * FROM admin WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $row = $result->fetch_assoc();

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $row['id'];

        header("Location: dashboard.php");
        exit();

    } else {
        $error = "❌ Invalid Username or Password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
    body { font-family: Arial; background:#f2f2f2; }
    .box {
        width: 300px; padding: 20px; margin: 100px auto;
        background: white; border-radius: 8px; box-shadow: 0 0 10px #ccc;
    }
    input { width: 100%; padding: 10px; margin: 10px 0; }
    button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; }
    .error { color: red; margin-top: 10px; }
</style>
</head>
<body>

<div class="box">
    <h3>Admin Login</h3>

    <?php if ($error != "") { echo "<p class='error'>$error</p>"; } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
