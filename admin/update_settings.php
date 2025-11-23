<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_username = trim($_POST['username']);
    $old_password = trim($_POST['old_password']);
    $new_password = trim($_POST['new_password']);
    $admin_id = $_SESSION['admin_id'];

    // Fetch current password from DB
    $sql = "SELECT password FROM admin WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $hashed_old = hash('sha256', $old_password);

        if ($hashed_old === $row['password']) {
            // Update username and password
            $new_hashed = hash('sha256', $new_password);
            $update_sql = "UPDATE admin SET username = ?, password = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("ssi", $new_username, $new_hashed, $admin_id);

            if ($update_stmt->execute()) {
                echo "<script>alert('✅ Admin credentials updated successfully!'); window.location='settings.php';</script>";
            } else {
                echo "<script>alert('❌ Error updating credentials!'); window.location='settings.php';</script>";
            }
        } else {
            echo "<script>alert('❌ Old password is incorrect!'); window.location='settings.php';</script>";
        }
    } else {
        echo "<script>alert('⚠️ Admin record not found!'); window.location='settings.php';</script>";
    }
}
?>
