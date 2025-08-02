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
?>
<!DOCTYPE html>
<html>
<head>
    <title>Digital Books</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .page-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* .sidebar {
            width: 250px;
            background-color: #f8f9fa;
            padding: 20px;
            box-sizing: border-box;
            border-right: 1px solid #ccc;
        } */

        .main-content {
            flex: 1;
            padding: 20px;
        }

        table {
            width: 80%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #aaa;
            text-align: center;
        }

        th {
            background-color: #f5f5f5;
        }

        h4 {
            margin-top: 0;
            color: #333;
        }
    </style>
</head>
<body>

<!-- Header -->
<?php include('include/header.php'); ?>

<!-- Sidebar + Main Content -->
<div class="page-wrapper">

    <!-- Sidebar on the left -->
    <div>
        <?php include('include/side-bar.php'); ?>
    </div>

    <!-- Content on the right -->
    <div class="main-content">
        <h4>Available Digital Notes</h4>
        <table>
            <thead style="text-align:center;">
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM digital_books");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['title']}</td>
                            <td>{$row['category']}</td>
                            <td><a href='view-digital-book.php?id={$row['id']}' class='btn-sm' target='_blank'>View</a></td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
