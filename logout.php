<?php

include 'session.php';
include 'checklogin.php';

// Destroy the session
session_unset(); // Unset all session variables
session_destroy(); // Destroy the session itself

// Alert the user and redirect to login page
echo '<script>alert("You have logged out!"); window.location.href = "login.php";</script>';
exit();

?>