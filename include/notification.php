<?php
if (!isset($_SESSION)) session_start();
if (!isset($conn)) {
    include("connection.php"); // Only include if $conn not already defined
}

function getNotificationCount($conn, $user_id) {
    if (!$conn || !$user_id) return 0;
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total FROM notifications WHERE user_id=?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

if (isset($_SESSION['id'])) {
    $user_id = $_SESSION['id'];
    $count = getNotificationCount($conn, $user_id);
    ?>
    <div class="notification-container">
      <div class="notification-icon" onclick="toggleNotificationDropdown()">
        🔔
        <span id="notification-count"><?php echo $count; ?></span>
      </div>
      <div id="notification-dropdown" class="notification-dropdown">
        <?php
        $result = mysqli_query($conn, "SELECT message, created_at FROM notifications WHERE user_id='$user_id' ORDER BY created_at DESC LIMIT 5");
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='notification-item'>
                        <p>{$row['message']}</p>
                        <small>" . date('d M Y, h:i A', strtotime($row['created_at'])) . "</small>
                      </div>";
            }
        } else {
            echo "<div class='notification-item'><p>No new notifications</p></div>";
        }
        ?>
      </div>
    </div>
    <?php
}
?>
