<?php
session_start();
include 'connection.php';
include('session_check.php');

$name = $_SESSION['user_name'];
$id = $_SESSION['id'];

if(empty($name))
{
    header("Location: index.php"); 
}

$select_book = mysqli_query($conn,"select count(*) from tbl_book where availability=1");
 $total_book = mysqli_fetch_row($select_book);

$issued_book = mysqli_query($conn,"select count(*) from tbl_issue where user_id='$id'  and status=1");
 $issued_book = mysqli_fetch_row($issued_book);

 $fine_per_day = 10; 
 $total_fine = 0;
 
 $fetch_issues = mysqli_query($conn, "SELECT due_date FROM tbl_issue WHERE user_id='$id' AND status=1");
 
 $today = date('Y-m-d');
 while($row = mysqli_fetch_assoc($fetch_issues)) {
     $due_date = $row['due_date'];
     $due = new DateTime($due_date);
     $now = new DateTime($today);
 
     if ($now > $due) {
         $diff = $due->diff($now)->days;
         $total_fine += $diff * $fine_per_day;
     }
 }

// Check for due date reminders (popup logic)
$showReminder = false;

// Only check if reminder hasn't been shown today
if (!isset($_SESSION['reminder_last_shown']) || $_SESSION['reminder_last_shown'] != $today) {
    $reminders = [];

    // Check issued book due dates
    $issue_check = mysqli_query($conn, "SELECT due_date FROM tbl_issue WHERE user_id='$id' AND status=1");
    while ($row = mysqli_fetch_assoc($issue_check)) {
        $due_date = $row['due_date'];
        $daysLeft = (new DateTime($today))->diff(new DateTime($due_date))->days;
        if ($today <= $due_date && $daysLeft <= 2) {
            $reminders[] = "Your issued book is due in $daysLeft day(s). Please return or renew it.";
        }
    }

    // Check reserve expire dates
    $reserve_check = mysqli_query($conn, "SELECT expire_date FROM tbl_reserve WHERE user_id='$id' AND status=1");
    while ($row = mysqli_fetch_assoc($reserve_check)) {
        $expire_date = $row['expire_date'];
        $daysLeft = (new DateTime($today))->diff(new DateTime($expire_date))->days;
        if ($today <= $expire_date && $daysLeft <= 2) {
            $reminders[] = "Your reserved book will expire in $daysLeft day(s). Please issue it soon.";
        }
    }

    if (!empty($reminders)) {
        $_SESSION['reminder_last_shown'] = $today; // Remember for today
        $showReminder = true;
    }
}



include('include/header.php'); ?>

  <div id="wrapper">

    <?php include('include/side-bar.php'); ?>

    <div id="content-wrapper">

      <div class="container-fluid">
        <h4>Dashboard</h4>

        <div class="row">

  <div class="col-sm-4">
    <section class="panel panel-featured-left panel-featured-primary">
      <div class="panel-body total">
        <div class="widget-summary">
          <div class="widget-summary-col widget-summary-col-icon">
            <div class="summary-icon bg-secondary">
              <i class="fa fa-book"></i>
            </div>
          </div>
          <div class="widget-summary-col">
            <div class="summary">
              <h4 class="title"><a href="book.php">Total Books</a></h4>
              <div class="info">
                <strong class="amount"><?php echo $total_book[0]; ?></strong><br>
                 
              </div>
            </div>
            
          </div>
        </div>
      </div>
    </section>
  </div>
  
  <div class="col-sm-4">
    <section class="panel panel-featured-left panel-featured-primary">
      <div class="panel-body issued">
        <div class="widget-summary">
          <div class="widget-summary-col widget-summary-col-icon">
            <div class="summary-icon bg-secondary">
              <i class="fa fa-book"></i>
            </div>
          </div>

          <div class="widget-summary-col">
            <div class="summary">
              <h4 class="title"><a href="issued-book.php">Book Issued</a></h4>
              <div class="info">
                <strong class="amount"><?php echo $issued_book[0]; ?></strong><br>               
              </div>
            </div>         
          </div>
        </div>
      </div>
    </section>
  </div>

<!-- <div class="col-sm-4">
  <section class="panel panel-featured-left panel-featured-primary">
      <div class="panel-body returned">
        <div class="widget-summary">
          <div class="widget-summary-col widget-summary-col-icon">
            <div class="summary-icon bg-secondary">
              <i class="fa fa-book"></i>
            </div>
          </div>
          <div class="widget-summary-col">
            <div class="summary">
              <h4 class="title">Reserved Books</h4>
              <div class="info">
                <strong class="amount"><?php echo $return_book; ?></strong><br>                
              </div>
            </div>
            <div class="summary-footer">
              <a class="text-muted text-uppercase"></a>
            </div>
          </div>
        </div>
      </div>
    </section>
</div> -->


  <div class="col-sm-4">
    <section class="panel panel-featured-left panel-featured-primary">
      <div class="panel-body available">
        <div class="widget-summary">
          <div class="widget-summary-col widget-summary-col-icon">
            <div class="summary-icon bg-secondary">
              <i class="fa fa-book"></i>
            </div>
          </div>
          <div class="widget-summary-col">
            <div class="summary">
              <h4 class="title"><a href="new_fine_calc.php">Fine</a></h4>
              <div class="info">
                <strong class="amount"><?php echo $total_fine; ?></strong><br>
                 
              </div>
            </div>
            
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
</div>
</div>
</div>


<!-- Reminder Modal -->
<?php if ($showReminder): ?>
    <div id="reminderModal" class="modal" style="display:block; position: fixed; top: 20%; left: 50%; transform: translate(-50%, 0); z-index: 9999; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 15px rgba(0,0,0,0.3);">
        <h5><i class="fa fa-bell text-warning"></i> Reminder</h5>
        <ul>
            <?php foreach ($reminders as $note): ?>
                <li><?= $note ?></li>
            <?php endforeach; ?>
        </ul>
        <button onclick="document.getElementById('reminderModal').style.display='none'" class="btn btn-sm btn-primary">OK</button>
    </div>
<?php endif; ?>

  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>
<?php include('include/footer.php'); ?>