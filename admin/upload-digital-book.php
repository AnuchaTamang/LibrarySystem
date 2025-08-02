<?php
include '../connection.php';
session_start();
if (!isset($_SESSION['id']) || !isset($_SESSION['name'])) {
    header("Location: index.php");
    exit();
}
$name = $_SESSION['name']; 
// session_start();
// include('../connection.php');

// Optional: check if admin is logged in
// $name = $_SESSION['name'];
// $id = $_SESSION['id'];
// if(empty($id))
// {
//     header("Location: index.php"); 
// }

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $author = $_POST['author'];

    if (isset($_FILES['pdf_file'])) {
        $pdf = $_FILES['pdf_file'];
        $filename = $pdf['name'];
        $temp = $pdf['tmp_name'];
        $folder = "../uploads/" . basename($filename);

        if (move_uploaded_file($temp, $folder)) {
            $sql = "INSERT INTO digital_books (title, category, author, pdf_file) VALUES ('$title', '$category', '$author', '$folder')";
            if (mysqli_query($conn, $sql)) {
                echo "<p style='color: green; text-align:center;'>Book uploaded successfully!</p>";
            } else {
                echo "<p style='color: red; text-align:center;'>Database error: " . mysqli_error($conn) . "</p>";
            }
        } else {
            echo "<p style='color: red; text-align:center;'>Failed to upload file.</p>";
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Upload Digital Notes</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
            margin: 30px auto;
            font-family: Arial, sans-serif;
            font-size: 16px;
        }

        td {
            padding: 12px 16px;
        }

        input[type="text"],
        input[type="file"] {
            width: 400px;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #218838;
        }

        tr td:first-child {
            text-align: right;
            font-weight: bold;
        }

        tr:last-child td {
            text-align: center;
        }
    </style>
</head>
<body>
<?php 
    include('include/header.php'); 

?>

<div style="display: flex;">
    <!-- Sidebar -->
    <div style="width: 250px;">
        <?php include('include/side-bar.php'); ?>
    </div>
    <div>

    <h4 style="padding-top:10px;">Upload Digital Book (PDF)</h4>

    <form action="" method="POST" enctype="multipart/form-data">
        <table>
            <tr>
                <td>Title:</td>
                <td><input type="text" name="title" required></td>
            </tr>
            <tr>
                <td>Category:</td>
                <td><input type="text" name="category" required></td>
            </tr>
            <tr>
                <td>Author:</td>
                <td><input type="text" name="author" required></td>
            </tr>
            <tr>
                <td>PDF File:</td>
                <td><input type="file" name="pdf_file" accept="application/pdf" required></td>
            </tr>
            <tr>
                <td colspan="2"><button type="submit" style="border-radius: 8px;" class="btn btn-primary">Upload</button></td>
            </tr>
        </table>
    </form>
    </div>
    </div>
</body>
</html>
