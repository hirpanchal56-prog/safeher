<?php
session_start();
include "connection.php";

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html?error=Please+login+first");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$userQuery = $conn->prepare("SELECT name FROM users WHERE user_id = ?");
$userQuery->bind_param("i", $user_id);
$userQuery->execute();
$userResult = $userQuery->get_result();
$user = $userResult->fetch_assoc();

// Fetch alerts for this user
$alertsQuery = $conn->prepare("
    SELECT alert_type, alert_message, alert_time 
    FROM alerts 
    WHERE user_id = ? 
    ORDER BY alert_time DESC
");
$alertsQuery->bind_param("i", $user_id);
$alertsQuery->execute();
$alerts = $alertsQuery->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fff5f8;
      color: #333;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #c2185b;
      color: white;
      padding: 15px;
      text-align: center;
    }
    .container {
      max-width: 800px;
      margin: 30px auto;
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 { color: #880e4f; }
    .alert {
      border-left: 6px solid #c2185b;
      background: #ffe6ef;
      padding: 10px 15px;
      border-radius: 8px;
      margin-bottom: 15px;
    }
    .alert h4 {
      margin: 0;
      color: #ad1457;
    }
    .alert small {
      color: #777;
      display: block;
      margin-top: 5px;
    }
  </style>
</head>
<body>

<header>
  <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?> 👋</h1>
</header>

<div class="container">
  <h2>🚨 Alerts for You</h2>

  <?php if ($alerts->num_rows > 0): ?>
    <?php while ($row = $alerts->fetch_assoc()): ?>
      <div class="alert">
        <h4><?php echo htmlspecialchars($row['alert_type']); ?></h4>
        <p><?php echo htmlspecialchars($row['alert_message']); ?></p>
        <small>📅 <?php echo htmlspecialchars($row['alert_time']); ?></small>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>No alerts yet.</p>
  <?php endif; ?>
</div>

</body>
</html>
