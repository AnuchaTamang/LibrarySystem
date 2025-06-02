<?php 
session_start();
include ('connection.php');
$name = $_SESSION['user_name'];
$ids = $_SESSION['id'];
$id = $_GET['id'];
$insert_issue = mysqli_query($conn, "insert into tbl_issue set book_id='$id', user_id='$ids', user_name='$name', status=3");
if($insert_issue > 0)
{
    // Step 2: Update reservation status to 'used' (status = 4), OR delete it
    mysqli_query($conn, "UPDATE tbl_reserve SET status=4 WHERE user_id='$ids' AND book_id='$id' AND status=1");

    // Step 3: Notify user
    ?>
<script type="text/javascript">
alert("Request sent successfully.");
window.location.href="book.php";
</script>
<?php
}
?>