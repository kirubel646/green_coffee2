<?php
// Check if a session is NOT active before starting one
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the admin_id session variable is set
if (!isset($_SESSION['admin_id'])) {
    // If not set, redirect to the admin login page
    // Assuming the login page is in the same directory as the file including this auth script
    header('Location: login.php');
    exit();
}

// If set, assign the admin ID for use in the page
$admin_id = $_SESSION['admin_id'];
?>
