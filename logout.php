<?php
// logout.php - Proses logout
session_start();

// Hapus semua session variables
$_SESSION = array();

// Destroy session
session_destroy();

// Redirect ke login page
header("location: login.php");
exit;
?>