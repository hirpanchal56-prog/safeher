<?php
include("connection.php");
session_start(); // Start the session at the very beginning

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        echo "<div class='message error'>❌ Both fields are required.<br><a href='login.html'><br>Go back</br></a></div>";
        exit;
    }

    // Select both the password hash AND the user_id
    $stmt = $conn->prepare("SELECT user_id, password_hash FROM users WHERE name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 0) {
        echo "<div class='message error'>❌ User not found.<br><a href='login.html'><br>Go back</br></a></div>";
        exit;
    }

    $stmt->bind_result($user_id, $hashed_password);
    $stmt->fetch();

    if (password_verify($password, $hashed_password)) {
        // Login successful, set session variables
        $_SESSION['username'] = $username;
        $_SESSION['user_id'] = $user_id; // Store the user's ID in the session
        // echo "<div class='message success'>✅ Login successful! Welcome, " . htmlspecialchars($username) . ".<br><a href='index.html'><br>Go to Home</br></a></div>";
        // alert("Login Successfull");
        echo "<script>alert('Login Successfull!');</script>";
        header("Location: index.html");
    } else {
        // echo "<div class='message error'>❌ Incorrect password.<br><a href='login.html'><br>Go back</br></a></div>";
        echo "<script>alert('Login Failed');</script>";
        header ("Location: login.html");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: login.html");
    exit();
}
?>