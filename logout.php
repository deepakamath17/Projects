<?php
session_start(); // Start the session

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to login page (change login.php to your login page)
header("Location: login.php");
exit();
?>
