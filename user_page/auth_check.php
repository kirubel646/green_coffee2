<?php
// This file enforces that a user must be logged in to view the page.
// Start the session if it hasn't been started already
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include the connection file to ensure database functions and unique_id are available
include('../components/connection.php');

// Check if the user is logged in
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    // User is not logged in, redirect them to the login page
    header('Location: login.php');
    exit(); // Stop script execution after redirect
}

// If the user is logged in, set the user_id variable for use in the page
$user_id = $_SESSION['user_id'];

// The rest of the page's code will follow the include statement.
?>