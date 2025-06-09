<?php
session_start();
include 'connection.php';
include('session_check.php');

$name = $_SESSION['user_name'];
$id = $_SESSION['id'];

if (empty($name)) {
    header("Location: index.php");
    exit;
}

$fine_per_day = 10;

$sql = "SELECT issue.id, issue.book_id, issue.user_name, issue.issue_date, issue.due_date, books.book_name 
        FROM tbl_issue AS issue
        JOIN tbl_book AS books ON issue.book_id = books.id
        WHERE issue.status = 1 AND issue.user_id = '$id'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Fine Calculation</title>
  <?php include('include/header.php'); ?> <!-- includes styles and navbar -->
</head>
<body>
  <div style="display: flex;">
    <div style="width: 250px;">
      <?php include('include/side-bar.php'); ?>
    </div>
    <div style="flex-grow: 1; padding: 10px;">
      <h4>Fine Calculation</h4>
      <table>
        <thead>
          <tr>
            <th>Issue ID</th>
            <th>Book Title</th>
            <th>User Name</th>
            <th>Issue Date</th>
            <th>Due Date</th>
            <th>Days Late</th>
            <th>Fine Amount (Rs)</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  $today = date('Y-m-d');
                  $days_late = floor((strtotime($today) - strtotime($row['due_date'])) / (60 * 60 * 24));
                  $fine = ($days_late > 0) ? $days_late * $fine_per_day : 0;

                  echo "<tr>
                          <td>{$row['id']}</td>
                          <td>{$row['book_name']}</td>
                          <td>{$row['user_name']}</td>
                          <td>{$row['issue_date']}</td>
                          <td>{$row['due_date']}</td>
                          <td>" . max($days_late, 0) . "</td>
                          <td>{$fine}</td>
                        </tr>";
              }
          } else {
              echo "<tr><td colspan='7'>No issued books found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
