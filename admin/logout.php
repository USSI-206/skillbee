<?php
session_start(); // Start session

session_unset();      // Clear all session variables
session_destroy();    // Destroy the session

header("Location: login"); // Change this to your login page file name
exit;
?>
