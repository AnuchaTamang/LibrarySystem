<?php
session_start();
include 'connection.php';

$user_id = $_SESSION['id'];
$notif_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($notif_id > 0) {
    // Update notification as read for this user only
    $query = "UPDATE notifications SET is_read = 1 WHERE id = $notif_id AND user_id = $user_id";
    mysqli_query($conn, $query);
}
?>
