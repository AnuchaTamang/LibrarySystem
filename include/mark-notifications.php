<?php
session_start();
include('connection.php');

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['id'];
mysqli_query($conn, "UPDATE notifications SET is_read = 1 WHERE user_id = $user_id");

header('Location: ../dashboard.php');  // Change to your dashboard page
exit;
?>
