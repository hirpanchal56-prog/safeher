<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html?error=Please+login+first");
    exit();
}
$current_page = 'users';
include "db_connect.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM users WHERE user_id=$id");
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE user_id=?");
    $stmt->bind_param("ssi", $name, $email, $user_id);
    if($stmt->execute()){
        header("Location: manage_users.php");
        exit();
    } else {
        $error = "Error updating user: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit User</title>
  <link rel="stylesheet" href="admin_dashboard.css">
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <main class="main-content">
    <h2>Edit User</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
      <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required><br><br>
      <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br><br>
      <button type="submit">Update User</button>
    </form>
  </main>
</body>
</html>
