<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html?error=Please+login+first");
    exit();
}
$current_page = 'dashboard';
include "db_connect.php";

// Fetch counts dynamically
$userCountQuery = $conn->query("SELECT COUNT(*) AS total FROM users");
$userCount = $userCountQuery->fetch_assoc()['total'];

$contactCountQuery = $conn->query("SELECT COUNT(*) AS total FROM emergency_contacts");
$contactCount = $contactCountQuery->fetch_assoc()['total'];

$alertCountQuery = $conn->query("SELECT COUNT(*) AS total FROM alerts");
$alertCount = $alertCountQuery->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admin_dashboard.css">
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <main class="main-content">
    <h2>Dashboard Overview</h2>
    <p>Welcome to the admin control panel. From here, you can manage users, view reports, and change system settings.</p>

    <div class="stats">
      <div class="card">
        <h3>👩‍💻 Users</h3>
        <p><?php echo $userCount; ?></p>
      </div>
      <div class="card">
        <h3>📞 Emergency Contacts</h3>
        <p><?php echo $contactCount; ?></p>
      </div>
      <div class="card">
        <h3>🚨 Alerts</h3>
        <p><?php echo $alertCount; ?></p>
      </div>
    </div>
  </main>
</body>
</html>
