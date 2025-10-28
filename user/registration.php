<?php
include("connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Registration Result</title>
    <link rel="stylesheet" href="popup_msg.css">
</head>
<body>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        echo "<div class='message error'>❌ Passwords do not match.<br><a href='registration.php'>Go back</a></div>";
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Correct the column names here to match your 'users' table structure
    $sql = "INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        echo "<div class='message success'>✅ Registered successfully!<br><a href='login.php'><br>Login here</nr></a></div>";
    } else {
        echo "<div class='message error'>❌ Error: " . htmlspecialchars($stmt->error) . "<br><a href='registration.php'><br>Go back</br></a></div>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<div class='message error'>❌ Invalid request.<br><a href='registration.php'>Go back</a></div>";
}

?>

</body>
</html>