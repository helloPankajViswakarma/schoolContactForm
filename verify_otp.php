<?php
include 'db.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $otp = $_POST['otp'];

    // Check if OTP matches
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND otp = ?");
    $stmt->bind_param("ss", $email, $otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Mark user as verified
        $update = $conn->prepare("UPDATE users SET verified = 1 WHERE email = ?");
        $update->bind_param("s", $email);
        $update->execute();

        // Redirect to index.php or dashboard
        header("Location: index.php?verified=1");
        exit();
    } else {
        $msg = "❌ Invalid OTP. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Verify OTP | Auth Project</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .container {
        width: 400px;
        background: #fff;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        text-align: center;
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        color: #333;
        font-size: 24px;
        margin-bottom: 10px;
    }

    p {
        color: #666;
        font-size: 14px;
        margin-bottom: 20px;
    }

    input[type="text"] {
        width: 100%;
        padding: 12px;
        margin: 10px 0 20px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        transition: 0.3s;
        text-align: center;
        letter-spacing: 2px;
    }

    input[type="text"]:focus {
        border-color: #2575fc;
        box-shadow: 0 0 5px rgba(37, 117, 252, 0.4);
        outline: none;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #2575fc;
        border: none;
        color: #fff;
        font-size: 16px;
        font-weight: 500;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s;
    }

    button:hover {
        background: #1e63d3;
        transform: translateY(-2px);
    }

    .error {
        color: red;
        margin-top: 15px;
        font-weight: 500;
    }

    .success {
        color: green;
        margin-top: 15px;
        font-weight: 500;
    }

    .back-link {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color: #2575fc;
        font-size: 14px;
        transition: color 0.3s;
    }

    .back-link:hover {
        color: #6a11cb;
        text-decoration: underline;
    }
</style>
</head>
<body>
    <div class="container">
        <h2>OTP Verification</h2>
        <p>We’ve sent a 6-digit OTP to your registered email.</p>

        <form method="post">
            <input type="hidden" name="email" value="<?= htmlspecialchars($_GET['email'] ?? '') ?>">
            <input type="text" name="otp" placeholder="Enter OTP" maxlength="6" required>
            <button type="submit">Verify OTP</button>
        </form>

        <?php if (!empty($msg)) : ?>
            <p class="error"><?= $msg ?></p>
        <?php endif; ?>

        <a href="register.php" class="back-link">← Back to Register</a>
    </div>
</body>
</html>
