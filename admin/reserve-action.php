<?php
include('../connection.php');

if (!isset($_GET['id']) || !isset($_GET['action'])) {
    header("Location: reserve-request.php");
    exit();
}

$id = intval($_GET['id']);
$action = $_GET['action'];

// Get user_id of the student who reserved
$query = mysqli_query($conn, "SELECT user_id FROM tbl_reserve WHERE id = $id");
if (!$query || mysqli_num_rows($query) == 0) {
    echo "<script>alert('Reservation not found.'); window.location.href='reserve-request.php';</script>";
    exit();
}
$row = mysqli_fetch_assoc($query);
$user_id = $row['user_id'];

if ($action == 'approve') {
    $update = mysqli_query($conn, "UPDATE tbl_reserve SET status = 1 WHERE id = $id");
    $msg = "Reservation approved.";

    $notification = "Your book reservation has been approved by admin.";
} elseif ($action == 'reject') {
    $update = mysqli_query($conn, "UPDATE tbl_reserve SET status = 2 WHERE id = $id");
    $msg = "Reservation rejected.";

    $notification = "Your book reservation has been rejected by admin.";
} else {
    $msg = "Invalid action.";
    $notification = null;
}

if ($notification) {
    $notification_escaped = mysqli_real_escape_string($conn, $notification);
    mysqli_query($conn, "INSERT INTO notifications (user_id, message) VALUES ($user_id, '$notification_escaped')");
}

echo "<script>alert('$msg'); window.location.href='reserve-request.php';</script>";
?>
