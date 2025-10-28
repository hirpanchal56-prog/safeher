<?php
session_start(); // Start the session to access $_SESSION variables
include("connection.php");

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must be logged in to add a contact.'); window.location.href='login.html';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the user_id from the session
    $user_id = $_SESSION['user_id'];
    
    // Sanitize and trim the form inputs
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $relation = trim($_POST['relation']);

    // CORRECTED LINE: Changed 'contacts' to 'emergency_contacts' and added 'user_id' column
    $stmt = $conn->prepare("INSERT INTO emergency_contacts (name, relation, email, contact, user_id) VALUES (?, ?, ?, ?, ?)");
    
    // Bind the user_id as an integer (i)
    $stmt->bind_param("ssssi", $name, $relation, $email, $contact, $user_id);

    if ($stmt->execute()) {
        echo "<script>alert('Contact saved successfully!'); window.location.href='emergency.html';</script>";
    } else {
        echo "❌ Error: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='emergency.html';</script>";
}
?>