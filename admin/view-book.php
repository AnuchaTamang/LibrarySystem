<?php
include '../connection.php';
session_start();
if (!isset($_SESSION['id']) || !isset($_SESSION['name'])) {
    header("Location: index.php");
    exit();
}
$name = $_SESSION['name']; 
$id = $_SESSION['id'];
?>

<?php include('include/header.php'); ?>
<div id="wrapper">

  <?php include('include/side-bar.php'); ?>

  <div id="content-wrapper">
    <div class="container-fluid">

      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="#">View Book</a>
        </li>
      </ol>

      <div class="card mb-3">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Category</th>
                  <th>Book No</th>
                  <th>Author</th>
                  <th>Publisher</th>
                  <th>Price</th>
                  <th>Quantity</th>
                  <th>Status</th>
                  <th>Barcode</th> <!-- ✅ Added column -->
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (isset($_GET['ids'])) {
                  $id = $_GET['ids'];
                  $delete_query = mysqli_query($conn, "DELETE FROM tbl_book WHERE id='$id'");
                }

                $select_query = mysqli_query($conn, "SELECT * FROM tbl_book");
                $sn = 1;
                while ($row = mysqli_fetch_array($select_query)) {
                ?>
                  <tr>
                    <td><?php echo $sn; ?></td>
                    <td><?php echo $row['book_name']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td><?php echo $row['isbnno']; ?></td>
                    <td><?php echo $row['author']; ?></td>
                    <td><?php echo $row['publisher']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <?php if ($row['availability'] == 1) { ?>
                      <td><span class="badge">Available</span></td>
                    <?php } else { ?>
                      <td><span class="badge">Not Available</span></td>
                    <?php } ?>

                    <!-- ✅ Barcode image cell -->
                    <td>
                      <?php 
                        $barcodeFile = '../barcodes/' . $row['isbnno'] . '.png';
                        if (file_exists($barcodeFile)) {
                          echo "<img src='$barcodeFile' width='100'>";
                        } else {
                          echo "<small>Not generated</small>";
                        }
                      ?>
                    </td>

                    <td>
                      <a href="edit-book.php?id=<?php echo $row['id']; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                      <a href="view-book.php?ids=<?php echo $row['id']; ?>" onclick="return confirmDelete()"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                    </td>
                  </tr>
                <?php $sn++;
                } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php include('include/footer.php'); ?>

<script language="JavaScript" type="text/javascript">
function confirmDelete() {
  return confirm('Are you sure want to delete this Book?');
}
</script>
