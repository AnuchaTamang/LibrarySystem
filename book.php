<?php
session_start();
include ('connection.php');
//include('connection2.php'); 
// include('session_check.php');

$name = $_SESSION['user_name'];
$ids = $_SESSION['id'];
if(empty($ids))
{
    header("Location: index.php"); 
}

?>

<?php include('include/header.php'); ?>
  <div id="wrapper">

    <?php include('include/side-bar.php'); ?>

    <div id="content-wrapper">

      <div class="container-fluid">

        <h4>View Books</h4>

  <div class="card mb-3">

            <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                                            <tr>
                                                <th>S.No.</th>
                                                <th>Name</th>
                                                <th>Category</th>
                                                <th>Author</th>
                                                <th>Book No</th>
                                                <th>Quantity</th>
                                                <th>Availability</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
                    if(isset($_GET['ids'])){
                      $id = $_GET['ids'];
                      $delete_query = mysqli_query($conn, "delete from tbl_book where id='$id'");
                      }
										$select_query = mysqli_query($conn, "select * from tbl_book where availability=1");
										$sn = 1;
										while($row = mysqli_fetch_array($select_query))
										{ 
										    ?>
                                            <tr>
                                                <td><?php echo $sn; ?></td>
                                                <td><?php echo $row['book_name']; ?></td>
                                                
                                                <td><?php echo $row['category']; ?></td>
                                                <td><?php echo $row['author']; ?></td>
                                                <td><?php echo $row['isbnno']; ?></td>
                                                <td><?php echo $row['quantity']; ?></td>
                                                <?php if($row['availability']==1 && $row['quantity'] > 0){
                                                  ?><td><span class="badge badge-success">Available</span></td>
                                        <?php } else { ?><td><span class="badge badge-danger">Not Available</span></td>
                                           <?php } 
                                          $id = $row['id'];
                                         
                                          $fetch_issue_details = mysqli_query($conn, "select status from tbl_issue where user_id='$ids' and book_id='$id'");
                                        $res = mysqli_fetch_row($fetch_issue_details);
                                        $issue_status = !empty($res) ? $res[0] : null;

                                          $fetch_reserve = mysqli_query($conn, "SELECT status FROM tbl_reserve WHERE user_id='$ids' AND book_id='$id' AND status IN (0,1)");
                                          $reserve_status = mysqli_fetch_row($fetch_reserve);
                                          $reserve_status = !empty($reserve_status) ? $reserve_status[0] : null;
                                          if(!empty($res)){
                                          $res = $res[0];
                                           }
                                           if($res==1){
                                                ?>
                                          <td><span class="badge badge-success">Issued</span>
                                           </td>
                                                <?php
                                               } else if($res==2){
                                                ?>
                                          <td><span class="badge badge-danger">Rejected</span>
                                           </td>
                                         <?php } 
                                         else if($res==3){
                                                ?>
                                          <td><span class="badge badge-primary">Request Sent</span>
                                           </td>
                                         <?php }
                                               else { ?>
                                                <td>
                                                  <?php
                                                  $today = date('Y-m-d');
                                                  ?>

                                                  <?php if ($issue_status == 1): ?>
                                                      <span class="badge badge-success">Issued</span>

                                                  <?php elseif ($issue_status == 3): ?>
                                                      <span class="badge badge-primary">Request Sent</span>

                                                  <?php elseif ($issue_status == 2): ?>
                                                      <span class="badge badge-danger">Rejected</span>

                                                  <?php elseif ($reserve_status === "0"): ?>
                                                      <span class="badge badge-warning">Reserved (Pending)</span>

                                                  <?php elseif ($reserve_status === "1"): // Approved ?>
                                                      <?php
                                                      $check_expiry = mysqli_query($conn, "SELECT expire_date FROM tbl_reserve WHERE user_id='$ids' AND book_id='$id' AND status=1 LIMIT 1");
                                                      $res_data = mysqli_fetch_assoc($check_expiry);

                                                      if ($res_data && $today <= $res_data['expire_date']) {
                                                        if ($row['availability'] == 1 && $row['quantity'] > 0){
                                                      ?>
                                                          <a href="book-issue.php?id=<?= $row['id']; ?>">
                                                              <button class="btn btn-success btn-sm">Issue (Reserved)</button>
                                                          </a>
                                                      <?php 
                                                      } else { 
                                                         echo '<span class="badge badge-danger">Not Available</span>';
                                                      }
                                                    }else{
                                                          echo'<span class="badge badge-secondary">Reservation Expired</span>';
                                                      }
                                                      ?>

                                                  <?php else: ?>
                                                        <?php if($row['quantity'] > 0): ?>
                                                            <a href="book-issue.php?id=<?= $row['id']; ?>">
                                                                <button class="btn btn-success btn-sm">Issue</button>
                                                            </a>
                                                        <?php else: ?>
                                                            
                                                        <?php endif; ?>

                                                        <a href="book-reserve.php?id=<?= $row['id']; ?>">
                                                            <button class="btn btn-warning btn-sm">Reserve</button>
                                                        </a>
                                                    <?php endif; ?>

                                                </td>


                                               <?php } ?>
                                            </tr>
										<?php $sn++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>                   
                        </div>
                    </div>
                </div>
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>
<?php include('include/footer.php'); ?>
 <script language="JavaScript" type="text/javascript">
function confirmDelete(){
    return confirm('Are you sure want to delete this Book?');
}
</script>