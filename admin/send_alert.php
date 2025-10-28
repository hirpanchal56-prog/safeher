<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html?error=Please+login+first");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_POST['user_id'];
    $type = $_POST['alert_type'];
    $message = $_POST['alert_message'];

    // Email subject and body template
    $subject = "🚨 New Alert from SafeHer: $type";
    $emailBodyTemplate = "
    <html>
      <body style='font-family: Arial, sans-serif;'>
        <h3 style='color:#c2185b;'>New $type Alert</h3>
        <p>$message</p>
        <p>Stay safe,<br><b>SafeHer Team</b></p>
      </body>
    </html>
    ";

    if ($user_id === 'all') {
        // Broadcast to all users
        $users = $conn->query("SELECT user_id, email FROM users");
        $stmt = $conn->prepare("INSERT INTO alerts (user_id, alert_type, alert_message) VALUES (?, ?, ?)");
        $count = 0;

        while ($user = $users->fetch_assoc()) {
            $stmt->bind_param("iss", $user['user_id'], $type, $message);
            if ($stmt->execute()) {
                $count++;

                // Send email to each user
                $to = $user['email'];
                $headers = "MIME-Version: 1.0\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8\r\n";
                $headers .= "From: SafeHer <no-reply@safeher.com>\r\n";

                // Send the email
                @mail($to, $subject, $emailBodyTemplate, $headers);
            }
        }

        header("Location: admin_alerts.php?success=Broadcast+sent+to+$count+users");
    } else {
        // Send to single user
        // Fetch user email
        $userEmail = $conn->prepare("SELECT email FROM users WHERE user_id = ?");
        $userEmail->bind_param("i", $user_id);
        $userEmail->execute();
        $emailResult = $userEmail->get_result()->fetch_assoc();
        $to = $emailResult['email'];

        // Insert alert in DB
        $stmt = $conn->prepare("INSERT INTO alerts (user_id, alert_type, alert_message) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $type, $message);

        if ($stmt->execute()) {
            // Send email
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8\r\n";
            $headers .= "From: SafeHer <no-reply@safeher.com>\r\n";

            @mail($to, $subject, $emailBodyTemplate, $headers);

            header("Location: admin_alerts.php?success=Alert+sent+successfully+and+email+delivered");
        } else {
            header("Location: admin_alerts.php?error=Failed+to+send+alert");
        }
    }

    exit();
}
?>
