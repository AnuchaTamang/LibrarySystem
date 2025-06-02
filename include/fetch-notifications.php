<?php
session_start();
include('connection.php');

$user_id = $_SESSION['id'] ?? 0;
$output = "";

if ($user_id) {
    // Mark all as read
    mysqli_query($conn, "UPDATE notifications SET is_read = 1 WHERE user_id = '$user_id'");

    $query = mysqli_query($conn, "
        SELECT message, created_at 
        FROM notifications 
        WHERE user_id = '$user_id' 
        ORDER BY created_at DESC 
        LIMIT 5
    ");

    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            $output .= "<div class='notification-item'>
                          <p>{$row['message']}</p>
                          <small>" . date('d M Y, h:i A', strtotime($row['created_at'])) . "</small>
                        </div>";
        }
    } else {
        $output .= "<div class='notification-item'><p>No new notifications</p></div>";
    }
}

echo $output;
?>
