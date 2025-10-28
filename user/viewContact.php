<?php
session_start();
include("connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Saved Contacts</title>
    <link rel="stylesheet" href="popup_msg.css">
    <link rel="stylesheet" href="viewContact.css">
</head>
<body>

<?php
// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<div class='message error'>❌ You must be logged in to view contacts.<br><a href='login.html'>Login here</a></div>";
    exit;
}

// Retrieve the logged-in user's ID from the session
$user_id = $_SESSION['user_id'];

// Use a prepared statement to select contacts for the current user
$stmt = $conn->prepare("SELECT id, name, relation, email, contact FROM emergency_contacts WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>All Saved Contacts</h2>";
echo "<table border='1'>";
echo "<tr>
          <th>Id</th>
          <th>Name</th>
          <th>Relation</th>
          <th>Email</th>
          <th>Contact</th>
      </tr>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['relation']}</td>
                <td>{$row['email']}</td>
                <td>{$row['contact']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No contacts saved.</td></tr>";
}

echo "</table>";

$stmt->close();
$conn->close();
?>

</body>
</html>