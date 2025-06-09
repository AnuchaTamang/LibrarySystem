<?php
session_start();
include('../connection.php');

$user_id = $_SESSION['id'];

mysqli_query($conn, "UPDATE notifications SET is_read = 1 WHERE user_id = '$user_id' AND is_read = 0");

echo json_encode(['status' => 'success']);
?>
