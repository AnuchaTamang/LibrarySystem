<?php
//session_start();

// Set timeout duration (in seconds) 
$timeout_duration = 3000;

if (isset($_SESSION['LAST_ACTIVITY'])) {
    if (time() - $_SESSION['LAST_ACTIVITY'] > $timeout_duration) {
        // Session expired due to inactivity
        session_unset();
        session_destroy();
        echo "<script>alert('Session expired. Please log in again.'); window.location.href='index.php';</script>";
        exit();
    }
}

// Update last activity time stamp
$_SESSION['LAST_ACTIVITY'] = time();

// Optional: block access if user ID or name not set
if (!isset($_SESSION['id']) || !isset($_SESSION['user_name'])) {
    header("Location: index.php");
    exit();
}
?>
