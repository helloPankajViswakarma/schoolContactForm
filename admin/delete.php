<?php
include '../db.php'; // Adjust if your db.php is elsewhere

$message = "";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Optional: Check if the record exists first
    $check = $conn->prepare("SELECT * FROM submissions WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Record exists, delete it
        $stmt = $conn->prepare("DELETE FROM submissions WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "Submission ID $id has been deleted successfully.";
        } else {
            $message = "Error deleting submission.";
        }
    } else {
        $message = "Submission not found.";
    }
} else {
    $message = "Invalid request.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Submission</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 40px; background-color: #f8f9fa; }
    .container {
      background: white;
      padding: 30px;
      border: 1px solid #ccc;
      border-radius: 8px;
      max-width: 500px;
      margin: auto;
      text-align: center;
    }
    h2 { color: #dc3545; }
    p { margin-top: 20px; }
    a.button {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 15px;
      background-color: #007BFF;
      color: white;
      text-decoration: none;
      border-radius: 4px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Delete Submission</h2>
    <p><?= htmlspecialchars($message) ?></p>
    <a class="button" href="dashboard.php">Go Back to Admin Panel</a>
  </div>
</body>
</html>
