<?php
// Start session for user tracking
session_start();

// Include database connection
include("connection.php");

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['username']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Women Safety Website</title>
  <link rel="stylesheet" href="styles.css"/>
  <link rel="stylesheet" href="dropdown.css"/>
  <link rel="stylesheet" href="footer.css"/>
  <link rel="stylesheet" href="emergency_btn.css"/>
  <link rel="stylesheet" href="user_menu.css"/>
</head>

<body>
   <header>
  <nav class="navbar">
    
    <h1 class="logo">SafeHer</h1>
    <ul class="nav-links">

      <li class="user-menu"> 
        <a href="#home">Home</a>
        <ul class="dropdown-content">
          <li><a href="victim.html">Victim Details</a></li>
          <li><a href="about.html">About us</a></li>
        </ul>
      </li>

      <li class="user-menu">
        <a href="emergency.html">Emergency Contacts</a>
      </li>

      <li class="user-menu">
        <a class="user-btn">User</a>
        <ul class="dropdown-content">
          <li><a href="registration.html">Register</a></li>
          <li><a href="login.php">Login</a></li>
          <li><a href="user_dashboard.php">My Alerts</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
     </li>


      <li class="user-menu">
        <a href="#more">More</a>
        <ul class="dropdown-content">
          <li><a href="rights.html">Women's Rights</a></li>
          <li><a href="laws.html">Women's Safety Laws</a></li>
          <li><a href="help.html">Women Helpline Numbers</a></li>
        </ul>
      </li>

    </ul>
  </nav>
</header>

  <main>
    <section class="hero">
      <h2>Your Safety, Our Priority</h2>
      <p>One click can save lives. Be prepared, stay safe.</p>
      <button class="emergency-btn">EMERGENCY</button>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 Women Safety App. Created By LJ UNIVERSITY, Crafted In Ahmedabad ❤️.</p>
  </footer>

  <!-- <script src="drop.js"></script> -->

</body>

<script>
  document.getElementById("logoutBtn").addEventListener("click", function(e) {
    e.preventDefault();

    // Example: Clear local storage/session (if used for login)
    localStorage.removeItem("loggedInUser");
    sessionStorage.removeItem("loggedInUser");

    // Redirect to home or login page
    alert("You have been logged out successfully.");
    window.location.href = "index.html"; // or "login.html"
  });
</script>


</html>
