<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html?error=Please+login+first");
    exit();
}
$current_page = 'users';
include "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    
    $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $email);
    if($stmt->execute()) {
        header("Location: manage_users.php");
        exit();
    } else {
        $error = "Error adding user: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add User</title>
  <link rel="stylesheet" href="admin_dashboard.css">
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <main class="main-content">
    <h2>Add New User</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
      <input type="text" name="name" placeholder="User Name" required><br><br>
      <input type="email" name="email" placeholder="User Email" required><br><br>
      <button type="submit">Add User</button>
    </form>
  </main>
</body>
</html>
