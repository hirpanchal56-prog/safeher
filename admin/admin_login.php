<?php
session_start();
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Compare hashed password
        if (md5($password) === $row['password_hash']) {
            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['admin_name'] = $row['name'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            // Wrong password
            header("Location: admin_login.html?error=Invalid+password");
            exit();
        }
    } else {
        // No admin found
        header("Location: admin_login.html?error=No+admin+found+with+that+email");
        exit();
    }
} else {
    header("Location: admin_login.html");
    exit();
}
?>
