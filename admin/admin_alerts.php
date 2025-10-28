<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html?error=Please+login+first");
    exit();
}
include "db_connect.php";

// Fetch users for dropdown
$users = $conn->query("SELECT user_id, name FROM users");

// Fetch alerts for display
$alerts = $conn->query("
    SELECT a.*, u.name 
    FROM alerts a 
    JOIN users u ON a.user_id = u.user_id 
    ORDER BY alert_time DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Send Alerts</title>
  <link rel="stylesheet" href="admin_dashboard.css">
  <style>
    .container { width: 80%; margin: 30px auto; }
    .card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }
    select, textarea {
      width: 100%; padding: 8px;
      border: 1px solid #ddd; border-radius: 6px;
    }
    button {
      background: #c2185b; color: white;
      padding: 10px 20px; border: none;
      border-radius: 6px; cursor: pointer;
    }
    button:hover { background: #ad1457; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { padding: 10px; border-bottom: 1px solid #f3c0d0; }
    th { background: #ffcce0; color: #880e4f; }
  </style>
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <div class="container">
    <div class="card">
      <h2>🚨 Send New Alert</h2>
      <form action="send_alert.php" method="POST">
        <label>Select User:</label>
        <select name="user_id" required>
          <option value="">-- Choose User --</option>
          <?php while($user = $users->fetch_assoc()): ?>
            <option value="<?php echo $user['user_id']; ?>">
              <?php echo htmlspecialchars($user['name']); ?>
            </option>
          <?php endwhile; ?>
        </select><br><br>

        <label>Alert Type:</label>
        <select name="alert_type" required>
          <option value="Safety">Safety</option>
          <option value="Emergency">Emergency</option>
          <option value="Information">Information</option>
        </select><br><br>

        <label>Message:</label><br>
        <textarea name="alert_message" rows="3" required></textarea><br><br>

        <button type="submit">Send Alert</button>
      </form>
    </div>

    <div class="card">
      <h2>📋 Sent Alerts</h2>
      <table>
        <thead>
          <tr>
            <th>User</th>
            <th>Type</th>
            <th>Message</th>
            <th>Time</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($alerts->num_rows > 0): ?>
            <?php while($alert = $alerts->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($alert['name']); ?></td>
                <td><?php echo htmlspecialchars($alert['alert_type']); ?></td>
                <td><?php echo htmlspecialchars($alert['alert_message']); ?></td>
                <td><?php echo htmlspecialchars($alert['alert_time']); ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
              <tr><td colspan="4">No alerts yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
