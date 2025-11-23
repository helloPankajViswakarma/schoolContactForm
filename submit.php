<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer manually (no-Composer project)
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';
require_once __DIR__ . '/PHPMailer/Exception.php';


// Include DB
include 'db.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $subject = $_POST['subject'];
  $message = $_POST['message'];

  // 1️⃣ Save data to Database
  $sql = "INSERT INTO submissions (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
  if ($conn->query($sql) === TRUE) {

    // 2️⃣ Send Email via PHPMailer
    $mail = new PHPMailer(true);

    try {
      //Server settings
      $mail->isSMTP();
      $mail->Host = 'smtp.gmail.com'; // SMTP server (example: Gmail)
      $mail->SMTPAuth = true;
      $mail->Username = 'hiipankajvishwakarma@gmail.com'; // your Gmail
      $mail->Password = 'bmqp qehr cigw nini';   // app password (NOT your Gmail password)
      $mail->SMTPSecure = 'tls';
      $mail->Port = 587;

      //Recipients
      $mail->setFrom($email, $name);
      $mail->addAddress('hiipankajvishwakarma@gmail.com', 'Admin'); // where to send form data

      
      //Content
      $mail->isHTML(true);
      $mail->Subject = "New Contact Form Submission: $subject";
      $mail->Body = "
        <h3>New Form Submission</h3>
        <p><b>Name:</b> $name</p>
        <p><b>Email:</b> $email</p>
        <p><b>Subject:</b> $subject</p>
        <p><b>Message:</b><br>$message</p>
      ";

      $mail->send();
      echo "<h3>✅ Message sent successfully! Thank you, $name.</h3>";

    } catch (Exception $e) {
      echo "❌ Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

  } else {
    echo "❌ Database Error: " . $conn->error;
  }

  $conn->close();
}
?>
