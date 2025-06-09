<?php 
include ('../connection.php');

if (!empty($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get the book_id related to this issue request
    $select_book_id = mysqli_query($conn, "SELECT book_id FROM tbl_issue WHERE id='$id'");
    $book_data = mysqli_fetch_assoc($select_book_id);
    $book_id = $book_data['book_id'];

    // Get current quantity of the book
    $select_quantity = mysqli_query($conn, "SELECT quantity FROM tbl_book WHERE id='$book_id'");
    $book_row = mysqli_fetch_assoc($select_quantity);
    $current_quantity = $book_row['quantity'];

    if ($current_quantity > 0) {
        // Proceed to issue book
        $duedate = date('Y-m-d');
        $newdate = date('Y-m-d', strtotime($duedate . ' + 15 days'));

        $update_issue = mysqli_query($conn, "UPDATE tbl_issue SET status=1, issue_date=CURDATE(), due_date='$newdate' WHERE id='$id'");
        $update_book = mysqli_query($conn, "UPDATE tbl_book SET quantity = quantity - 1 WHERE id='$book_id'");

        if ($update_issue && $update_book) {
            echo "<script>alert('Book Issued.'); window.location.href='issue-request.php';</script>";
        } else {
            echo "<script>alert('Error issuing book.'); window.location.href='issue-request.php';</script>";
        }
    } else {
        // Quantity is 0, cannot issue
        echo "<script>alert('Cannot issue book: Quantity is 0.'); window.location.href='issue-request.php';</script>";
    }
}

if (!empty($_GET['ids'])) {
    $ids = $_GET['ids'];
    $update_issue = mysqli_query($conn, "UPDATE tbl_issue SET status=2 WHERE id='$ids'");

    if ($update_issue) {
        echo "<script>alert('Rejected.'); window.location.href='issue-request.php';</script>";
    } else {
        echo "<script>alert('Error rejecting request.'); window.location.href='issue-request.php';</script>";
    }
}
?>
