<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html?error=Please+login+first");
    exit();
}
include "db_connect.php";

$user_id = $_SESSION['user_id'];
$alerts = $conn->prepare("SELECT * FROM alerts WHERE user_id = ? ORDER BY alert_time DESC");
$alerts->bind_param("i", $user_id);
$alerts->execute();
$result = $alerts->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Alerts</title>
  <link rel="stylesheet" href="user_dashboard.css">
  <style>
    .alert-box {
      width: 80%;
      margin: 30px auto;
      background: #fff;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th, td { padding: 10px; border-bottom: 1px solid #f8bbd0; }
    thead { background-color: #f8bbd0; color: #880e4f; }
  </style>
</head>
<body>
  <h2 style="text-align:center;color:#c2185b;">📢 My Alerts</h2>
  <div class="alert-box">
    <table>
      <thead>
        <tr>
          <th>Type</th>
          <th>Message</th>
          <th>Time</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while ($alert = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($alert['alert_type']); ?></td>
              <td><?php echo htmlspecialchars($alert['alert_message']); ?></td>
              <td><?php echo htmlspecialchars($alert['alert_time']); ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="3">No alerts found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
