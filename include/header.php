<?php
function getNotificationCount($conn, $user_id) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM notifications WHERE user_id='$user_id'");
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}
?>


<!DOCTYPE html>
<html lang="en">

<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">

  
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Library Management System</title>
  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin.css" rel="stylesheet">
  <link href="css/custom_style.css?ver=1.1" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href='https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css' rel='stylesheet' />
  <link href="vendor/datatables/dataTables.bootstrap4.css" rel="stylesheet">
  <link href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css" rel="stylesheet" />

  <style>
  .notification-container {
  position: relative;
  display: inline-block;
  margin-left: 20px;
  cursor: pointer;
}

.notification-icon {
  font-size: 22px;
  color: #fff;
  position: relative;
}

#notification-count {
  position: absolute;
  top: -8px;
  right: -10px;
  background: red;
  color: white;
  font-size: 10px;
  padding: 2px 5px;
  border-radius: 50%;
}

.notification-dropdown {
  display: none;
  position: absolute;
  right: 0;
  top: 30px;
  background-color: #fff;
  min-width: 250px;
  max-height: 300px;
  overflow-y: auto;
  box-shadow: 0 0 10px rgba(0,0,0,0.2);
  z-index: 1000;
}

.notification-item {
  padding: 10px;
  border-bottom: 1px solid #eee;
}

.notification-item:hover {
  background-color: #f5f5f5;
}

.notification-item small {
  display: block;
  color: #666;
  font-size: 11px;
  margin-top: 3px;
}

   </style>
 </head>
<body id="page-top">

  <nav class="navbar navbar-expand navbar-dark bg-dark static-top">

  <img src="img/cc.png" style="width:76px;height:70px;">     
                       
    <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0">
     <span >Welcome, <?php echo $name; ?></span>
    </form>

<div class="notification-container">
  <div class="notification-icon" onclick="toggleNotificationDropdown()">
    🔔
    <span id="notification-count"><?php echo getNotificationCount($conn, $_SESSION['id']); ?></span>
  </div>
  <div id="notification-dropdown" class="notification-dropdown">
    <?php
    $user_id = $_SESSION['id'];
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


    <!-- Navbar -->
    <ul class="navbar-nav ml-auto ml-md-0">
     
     
      <li class="nav-item dropdown no-arrow">
        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-user"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
          
          <a class="dropdown-item" href="logout.php" >Logout</a>
        </div>
      </li>
    </ul>

  </nav>

  <script>
function toggleNotificationDropdown() {
  var dropdown = document.getElementById("notification-dropdown");
  dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
}

window.onclick = function(event) {
  if (!event.target.matches('.notification-icon') && !event.target.closest('.notification-dropdown')) {
    var dropdown = document.getElementById("notification-dropdown");
    if (dropdown) dropdown.style.display = "none";
  }
}
</script>
</body>