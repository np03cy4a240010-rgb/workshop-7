<?php
//End the session (log the user out), then return to login page.

session_start();

// Clear all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to login
header("Location: login.php");
exit;
