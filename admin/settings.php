<?php
include("db_connect.php");
session_start();

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

// ✅ Handle Profile Update
if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (!empty($name) && !empty($email)) {
        $stmt = $conn->prepare("UPDATE admins SET name = ?, email = ? WHERE admin_id = ?");
        $stmt->bind_param("ssi", $name, $email, $admin_id);
        $stmt->execute();
        $success = "✅ Profile updated successfully.";
        $stmt->close();
    } else {
        $error = "❌ All fields are required.";
    }
}

// ✅ Handle Alert Sending
if (isset($_POST['send_alert'])) {
    $user_id = $_POST['user_id'];
    $alert_type = $_POST['alert_type'];
    $alert_message = $_POST['alert_message'];

    // Fetch user info
    $stmt = $conn->prepare("SELECT email, name FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($user_email, $user_name);
    $stmt->fetch();
    $stmt->close();

    // Insert into alerts table
    $stmt = $conn->prepare("INSERT INTO alerts (user_id, alert_type, alert_message) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $alert_type, $alert_message);

    if ($stmt->execute()) {
        // Send Email Notification
        $subject = "SafeHer Alert: $alert_type";
        $body = "
        Hello $user_name,<br><br>
        You have a new alert:<br>
        <b>Type:</b> $alert_type <br>
        <b>Message:</b> $alert_message <br><br>
        Please log in to your SafeHer account for more details.<br><br>
        Stay Safe,<br><b>SafeHer Team</b>
        ";
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8\r\n";
        $headers .= "From: SafeHer Alerts <no-reply@safeher.com>\r\n";

        mail($user_email, $subject, $body, $headers);
        $success = "✅ Alert sent to $user_name ($user_email)";
    } else {
        $error = "❌ Failed to send alert.";
    }
    $stmt->close();
}

// ✅ Handle Maintenance Actions
if (isset($_POST['clear_old_alerts'])) {
    $conn->query("DELETE FROM alerts WHERE alert_time < NOW() - INTERVAL 30 DAY");
    $success = "🧹 Old alerts cleared (older than 30 days).";
}

if (isset($_POST['export_alerts'])) {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=alerts_export.csv");
    $output = fopen("php://output", "w");
    fputcsv($output, ['Alert ID', 'User ID', 'Type', 'Message', 'Time']);

    $rows = $conn->query("SELECT * FROM alerts ORDER BY alert_time DESC");
    while ($row = $rows->fetch_assoc()) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

// Fetch admin info
$adminData = $conn->query("SELECT name, email FROM admins WHERE admin_id = $admin_id")->fetch_assoc();


// Fetch users
$users = $conn->query("SELECT user_id, name, email FROM users ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Settings</title>
<link rel="stylesheet" href="admin_dashboard.css">
<style>
body { background: #ffe6ef; font-family: 'Poppins', sans-serif; }
.container {
  max-width: 900px; margin: 40px auto; background: #fff;
  padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
h2 { color: #ad1457; border-bottom: 2px solid #f8bbd0; padding-bottom: 5px; }
form { margin-top: 20px; display: flex; flex-direction: column; gap: 12px; }
input, textarea, select {
  padding: 10px; border: 1px solid #ccc; border-radius: 6px;
}
button {
  background: #c2185b; color: white; border: none;
  padding: 10px 15px; border-radius: 6px; cursor: pointer;
  transition: 0.3s;
}
button:hover { background: #ad1457; }
.message {
  text-align: center; padding: 10px; border-radius: 6px; margin-bottom: 15px;
}
.success { background: #d4edda; color: #155724; }
.error { background: #f8d7da; color: #721c24; }
.section { margin-top: 40px; }
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
  <div class="container">
    <h2>⚙️ Admin Settings</h2>

    <?php if(isset($success)) echo "<div class='message success'>$success</div>"; ?>
    <?php if(isset($error)) echo "<div class='message error'>$error</div>"; ?>

    <!-- Admin Profile Section -->
    <div class="section">
      <h3>👤 Profile Settings</h3>
      <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($adminData['name']) ?>" required>
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($adminData['email']) ?>" required>
        <button type="submit" name="update_profile">Update Profile</button>
      </form>
    </div>


    <!-- Maintenance Section -->
    <div class="section">
      <h3>🧹 System Maintenance</h3>
      <form method="POST">
        <button type="submit" name="clear_old_alerts">Clear Old Alerts (30+ Days)</button>
        <button type="submit" name="export_alerts">Export Alerts (CSV)</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>
