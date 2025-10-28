<?php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session completely
session_destroy();

// Redirect to login page with success message
header("Location: login.php?message=You+have+been+logged+out+successfully");
exit();
?>
