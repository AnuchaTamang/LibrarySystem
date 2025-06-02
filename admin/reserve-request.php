<?php
session_start();
include('../connection.php');

if (!isset($_SESSION['id']) || !isset($_SESSION['name'])) {
    header("Location: index.php");
    exit();
}
$name = $_SESSION['name']; 
include('include/header.php');
?>

<div id="wrapper">
    <?php include('include/side-bar.php'); ?>
    <div id="content-wrapper">
        <div class="container-fluid">
            <h4>Book Reservation Requests</h4>

            <div class="card mb-3">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>User Name</th>
                                    <th>Book Name</th>
                                    <th>Reserved On</th>
                                    <th>Expires On</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sn = 1;
                                $query = mysqli_query($conn, "
                                SELECT r.*, b.book_name 
                                FROM tbl_reserve r 
                                JOIN tbl_book b ON r.book_id = b.id 
                                WHERE r.status IN (0, 1)
                                AND NOT EXISTS (
                                    SELECT 1 FROM tbl_issue i 
                                    WHERE i.book_id = r.book_id 
                                        AND i.user_id = r.user_id 
                                        AND i.status IN (1, 2)
                                )
                                ORDER BY r.created_at DESC
                            ");


                                while ($row = mysqli_fetch_assoc($query)) {
                                    $status = $row['status'];
                                    $statusText = '';
                                    $badgeClass = '';

                                    if ($status == 0) {
                                        $statusText = 'Pending';
                                        $badgeClass = 'badge-warning';
                                    } elseif ($status == 1) {
                                        $statusText = 'Approved';
                                        $badgeClass = 'badge-success';
                                    } elseif ($status == 2) {
                                        $statusText = 'Rejected';
                                        $badgeClass = 'badge-danger';
                                    } elseif ($status == 3) {
                                        $statusText = 'Expired';
                                        $badgeClass = 'badge-secondary';
                                    }
                                    ?>
                                    <tr>
                                        <td><?= $sn++; ?></td>
                                        <td><?= $row['user_name']; ?></td>
                                        <td><?= $row['book_name']; ?></td>
                                        <td><?= $row['reserve_date']; ?></td>
                                        <td><?= $row['expire_date']; ?></td>
                                        <td><span class="badge <?= $badgeClass; ?>"><?= $statusText; ?></span></td>
                                        <td>
                                            <?php if ($status == 0): ?>
                                                <a href="reserve-action.php?id=<?= $row['id']; ?>&action=approve" class="btn btn-sm btn-success">Approve</a>
                                                <a href="reserve-action.php?id=<?= $row['id']; ?>&action=reject" class="btn btn-sm btn-danger">Reject</a>
                                            <?php else: ?>
                                                <em>No action available</em>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>                   
            </div>
        </div>
    </div>
</div>

<?php include('include/footer.php'); ?>
