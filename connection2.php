<?php
$server2 = "localhost:3307";  // Change if using different port
$username2 = "root";
$password2 = "";
$database2 = "lms_second"; // Second DB

$conn2 = mysqli_connect($server2, $username2, $password2, $database2);

if (!$conn2) {
    die("Connection to second database failed: " . mysqli_connect_error());
}
?>
