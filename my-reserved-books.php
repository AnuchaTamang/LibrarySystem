<?php
session_start();
include('connection.php');
include('session_check.php');

$name = $_SESSION['user_name'];
$id = $_SESSION['id'];

if (empty($name)) {
    header("Location: index.php");
    exit;
}

// Automatically mark expired reservations and notify user
$dateToday = date("Y-m-d");

// Get reservations that have expired but not marked as expired
$expiredQuery = "
    SELECT r.id, r.book_id, b.book_name 
    FROM tbl_reserve r 
    JOIN tbl_book b ON r.book_id = b.id 
    WHERE r.user_id = '$id' 
    AND r.status IN (0,1) 
    AND r.expire_date < '$dateToday'
";

$expiredResult = mysqli_query($conn, $expiredQuery);

while ($row = mysqli_fetch_assoc($expiredResult)) {
    $reserveId = $row['id'];
    $bookName = $row['book_name'];

    // Mark as expired
    mysqli_query($conn, "UPDATE tbl_reserve SET status = 3 WHERE id = '$reserveId'");

    // Avoid duplicate notification: check if already notified
    $msg = "Your reservation for '{$bookName}' has expired.";
    $escapedMsg = mysqli_real_escape_string($conn, $msg);

    $checkNotif = mysqli_query($conn, "
        SELECT id FROM notifications 
        WHERE user_id = '$id' 
        AND message = '$escapedMsg'
        LIMIT 1
    ");

    if (mysqli_num_rows($checkNotif) == 0) {
        mysqli_query($conn, "
            INSERT INTO notifications (user_id, message, is_read, created_at)
            VALUES ('$id', '$escapedMsg', 0, NOW())
        ");
    }
}
?>

<?php include('include/header.php'); ?>
<div id="wrapper">
    <?php include('include/side-bar.php'); ?>

    <div id="content-wrapper">
        <div class="container-fluid">
            <h4>My Reserved Books</h4>
            <div class="card mb-3">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Book Name</th>
                                    <th>Author</th>
                                    <th>Reserved On</th>
                                    <th>Expire Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "
                                    SELECT r.*, b.book_name, b.author 
                                    FROM tbl_reserve r 
                                    JOIN tbl_book b ON r.book_id = b.id 
                                    WHERE r.user_id = '$id' 
                                    AND r.status IN (0,1,2) 
                                    ORDER BY r.created_at DESC
                                ";

                                $result = mysqli_query($conn, $query);
                                $sn = 1;

                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>" . $sn++ . "</td>";
                                    echo "<td>" . htmlspecialchars($row['book_name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['author']) . "</td>";
                                    echo "<td>" . $row['created_at'] . "</td>";
                                    echo "<td>" . $row['expire_date'] . "</td>";

                                    echo "<td>";
                                    switch ($row['status']) {
                                        case 0:
                                            echo "<span class='badge badge-warning'>Pending</span>";
                                            break;
                                        case 1:
                                            echo "<span class='badge badge-success'>Approved</span>";
                                            break;
                                        case 2:
                                            echo "<span class='badge badge-danger'>Rejected</span>";
                                            break;
                                    }
                                    echo "</td>";
                                    echo "</tr>";
                                }

                                if (mysqli_num_rows($result) == 0) {
                                    echo "<tr><td colspan='6' class='text-center'>No active reservations found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>                   
            </div>
        </div>
    </div>
</div>

<?php include('include/footer.php'); ?>
