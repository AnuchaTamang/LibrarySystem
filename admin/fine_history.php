<?php
// Include database connection
include('../connection.php');
session_start();
if (!isset($_SESSION['id']) || !isset($_SESSION['name'])) {
    header("Location: index.php");
    exit();
}
$name = $_SESSION['name']; 

// Fine per day setting
$fine_per_day = 10;

// Handle marking fine as paid
if (isset($_POST['mark_paid']) && isset($_POST['mark_paid_id'])) {
    $issue_id = intval($_POST['mark_paid_id']);
    $update = "UPDATE tbl_issue SET fine_status = 'Paid' WHERE id = $issue_id";
    mysqli_query($conn, $update);
    echo "<script>window.location.href='fine-history.php';</script>";
    exit();
}

// SQL Query to fetch fine history
$query = "
    SELECT 
        i.id AS issue_id,
        s.fullname AS student_name,
        b.book_name,
        i.issue_date,
        i.due_date,
        i.status,
        i.fine_status,
        DATEDIFF(CURDATE(), i.due_date) AS days_late
    FROM tbl_issue i
    JOIN reg_student s ON s.id = i.user_id
    JOIN tbl_book b ON b.id = i.book_id
    ORDER BY i.due_date DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fine History - Admin Panel</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h4 { padding-left:40px; }
        table {
            width: 95%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #f4f4f4;
        }
        button {
            padding: 5px 10px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
<?php include('include/header.php'); ?>
<div id="wrapper">
    <?php include('include/side-bar.php'); ?>
    <div id="content-wrapper">
        <h4>Fine History</h4>

        <table>
            <thead style="text-align:center;">
                <tr>
                    <th>Student Name</th>
                    <th>Book Name</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Days Late</th>
                    <th>Fine (Rs)</th>
                    <th>Fine Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $days_late = max(0, $row['days_late']);
                        $fine_amount = $days_late * $fine_per_day;

                        // Skip if no fine
                        if ($fine_amount <= 0) continue;

                        $fine_status = $row['fine_status'] ?? 'Pending';

                        echo "<tr>
                            <td>{$row['student_name']}</td>
                            <td>{$row['book_name']}</td>
                            <td>{$row['issue_date']}</td>
                            <td>{$row['due_date']}</td>
                            <td>{$days_late}</td>
                            <td>Rs {$fine_amount}</td>
                            <td style='color:" . ($fine_status == 'Paid' ? 'green' : 'red') . "'>$fine_status</td>
                            <td>";

                        if ($fine_status === 'Pending') {
                            echo "<form method='POST' action=''>
                                    <input type='hidden' name='mark_paid_id' value='{$row['issue_id']}' />
                                    <button type='submit' name='mark_paid'>Mark as Paid</button>
                                  </form>";
                        } else {
                            echo "—";
                        }

                        echo "</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>No records found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
