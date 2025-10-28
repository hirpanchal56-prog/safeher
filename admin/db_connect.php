<?php
$servername = "localhost";
$username = "root";   // your MySQL username
$password = "";       // your MySQL password (keep blank if using XAMPP default)
$dbname = "safeher";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
