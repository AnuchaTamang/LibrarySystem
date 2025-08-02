<?php

//$name = $_SESSION['name'];
$user_id = $_SESSION['id'];

// Fetch notifications
$notifications = mysqli_query($conn, "
    SELECT * FROM notifications 
    WHERE user_id = '$user_id' AND is_read = 0
    ORDER BY created_at DESC 
    LIMIT 5
");

$unread = mysqli_num_rows(mysqli_query($conn, "
    SELECT id FROM notifications 
    WHERE user_id = '$user_id' AND is_read = 0
"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Library Management System</title>

  <!-- Styles -->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="css/sb-admin.css" rel="stylesheet">
  <link href="css/custom_style.css?ver=1.1" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href='https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css' rel='stylesheet' />
  <link href="vendor/datatables/dataTables.bootstrap4.css" rel="stylesheet">
  <link href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css" rel="stylesheet" />
</head>

<body id="page-top">
  <nav class="navbar navbar-expand navbar-dark bg-dark static-top" style="border-bottom: 1px solid #c4c4c4ff;">
    <img src="img/cc.png" style="width:76px;height:70px;">     

    <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0">
      <span class="text-white">Welcome, <?php echo $name; ?></span>
    </form>

    <ul class="navbar-nav ml-auto ml-md-0">

      <!--Notification Dropdown -->
      <li class="nav-item dropdown no-arrow mx-1">
        <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-toggle="dropdown">
          <i class="fas fa-bell"></i>
          <?php if ($unread > 0): ?>
            <span class="badge badge-danger badge-counter"><?= $unread ?></span>
          <?php endif; ?>
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="notifDropdown">
          <h6 class="dropdown-header">Notifications</h6>
          <?php if (mysqli_num_rows($notifications) > 0): ?>
            <?php while ($note = mysqli_fetch_assoc($notifications)): ?>
              <a class="dropdown-item small text-dark" href="#">
                <?= $note['message']; ?>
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

  <!-- Mark notifications as read on click -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    $('#notifDropdown').on('click', function () {
      $.get("mark-read.php", function(response) {
        // Hide the badge count
        $('.badge-counter').remove();
      });
    });
  });
</script>

