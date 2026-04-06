<?php
session_start();

// Clear user-specific session data
unset($_SESSION['id']);
unset($_SESSION['name']);
unset($_SESSION['email']);
unset($_SESSION['phone_number']);
unset($_SESSION['address']);
unset($_SESSION['created_at']);

// Set a logout success message
$_SESSION['message'] = "You have successfully logged out.";

// Redirect back to the profile page
header("Location: profile.php");
exit();
?>
