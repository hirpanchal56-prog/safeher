<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html?error=Please+login+first");
    exit();
}
$current_page = 'users';
include "db_connect.php";

// Fetch all users
$result = $conn->query("SELECT * FROM users ORDER BY user_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users</title>
  <link rel="stylesheet" href="admin_dashboard.css">
  <script>
    function confirmDelete(name) {
      return confirm("Are you sure you want to delete user: " + name + "?");
    }
  </script>
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <main class="main-content">
    <h2>Manage Users</h2>
    <a href="add_user.php" class="add-btn">➕ Add New User</a>

    <table class="data-table">
      <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Actions</th>
      </tr>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['user_id']; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td>
          <a href="edit_user.php?id=<?php echo $row['user_id']; ?>">✏️ Edit</a> |
          <a href="delete_user.php?id=<?php echo $row['user_id']; ?>" onclick="return confirmDelete('<?php echo $row['name']; ?>')">🗑️ Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </main>
</body>
</html>
