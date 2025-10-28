<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html?error=Please+login+first");
    exit();
}
include "db_connect.php";

$id = $_GET['id'];
$conn->query("DELETE FROM users WHERE user_id=$id");
header("Location: manage_users.php");
exit();
