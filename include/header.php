<?php
//session_start();
include 'connection.php';

$user_id = $_SESSION['id'];
$name = $_SESSION['user_name'] ?? 'Student';  // Just in case

// Fetch latest 5 notifications, unread first
$notifications = mysqli_query($conn, "
    SELECT * FROM notifications 
    WHERE user_id = '$user_id' 
    ORDER BY is_read ASC, created_at DESC
    LIMIT 5
");

// Count unread notifications
$unread_result = mysqli_query($conn, "
    SELECT COUNT(*) AS cnt FROM notifications 
    WHERE user_id = '$user_id' AND is_read = 0
");
$unread_row = mysqli_fetch_assoc($unread_result);
$unread = $unread_row['cnt'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Library Management System</title>

  <!-- Styles -->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" />
  <link href="css/sb-admin.css" rel="stylesheet" />
  <link href="css/custom_style.css?ver=1.1" rel="stylesheet" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href='https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css' rel='stylesheet' />
  <link href="vendor/datatables/dataTables.bootstrap4.css" rel="stylesheet">
  <link href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css" rel="stylesheet" />
  
  <!-- jQuery CDN -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    .notification-item.text-muted {
      color: gray !important;
      pointer-events: none;
      cursor: default;
    }
    .badge-counter {
      position: absolute;
      transform: translate(50%, -50%);
      top: 0;
      right: 0;
      font-size: 0.75rem;
      background: red;
      color: white;
      padding: 2px 6px;
      border-radius: 10px;
      font-weight: bold;
    }
  </style>
</head>

<body id="page-top">
  <nav class="navbar navbar-expand navbar-dark static-top" style="background-color: #03978aff; border-bottom: 1px solid #c4c4c4ff;">

    <img src="img/cc.png" style="width:76px;height:70px;">     

    <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0">
      <span class="text-white">Welcome, <?php echo htmlspecialchars($name); ?></span>
    </form>

    <ul class="navbar-nav ml-auto ml-md-0">

      <!--Notification Dropdown -->
      <li class="nav-item dropdown no-arrow mx-1">
        <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="position: relative;">
          <i class="fas fa-bell fa-fw"></i>
          <?php if ($unread > 0): ?>
            <span class="badge badge-danger badge-counter"><?= $unread ?></span>
          <?php endif; ?>
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="notifDropdown" style="width: 300px; max-height: 400px; overflow-y: auto;">
          <h6 class="dropdown-header">Notifications</h6>
          <?php if (mysqli_num_rows($notifications) > 0): ?>
            <?php while ($note = mysqli_fetch_assoc($notifications)): ?>
              <a href="#" 
                 class="dropdown-item small notification-item <?php if ($note['is_read']) echo 'text-muted'; ?>" 
                 data-id="<?= $note['id'] ?>">
                <?= htmlspecialchars($note['message']); ?><br />
                <small class="text-gray-500"><?= date("M d, Y H:i", strtotime($note['created_at'])) ?></small>
              </a>
            <?php endwhile; ?>
          <?php else: ?>
            <span class="dropdown-item text-muted">No notifications</span>
          <?php endif; ?>
        </div>
      </li>

      <!-- 👤 User Dropdown -->
      <li class="nav-item dropdown no-arrow">
        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
          <i class="fas fa-user"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
          <!-- <a class="dropdown-item" href="change-password.php">Change Password</a> -->
          <a class="dropdown-item" href="logout.php">Logout</a>
        </div>
      </li>
    </ul>
  </nav>

  <script>
  $(document).ready(function () {
    $('.dropdown-menu').on('click', '.notification-item', function (e) {
      e.preventDefault();
      var notifItem = $(this);
      var notifId = notifItem.data('id');

      // Prevent re-click on already read notification
      if (notifItem.hasClass('text-muted')) return;

      $.get('mark-read.php?id=' + notifId, function () {
        notifItem.addClass('text-muted');
        notifItem.off('click');

        var badge = $('.badge-counter');
        if (badge.length) {
          var count = parseInt(badge.text());
          count = count > 0 ? count - 1 : 0;
          if (count === 0) {
            badge.remove();
          } else {
            badge.text(count);
          }
        }
      }).fail(function () {
        alert('Failed to mark notification as read. Please try again.');
      });
    });
  });
  </script>
</body>
</html>
