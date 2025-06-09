<?php
include '../connection.php';
session_start();
if (!isset($_SESSION['id']) || !isset($_SESSION['name'])) {
    header("Location: index.php");
    exit();
}
$name = $_SESSION['name'];
$id = $_SESSION['id'];

$book_id = intval($_GET['id']); // Get book ID from URL

// Fetch existing book details
$sql = "SELECT * FROM digital_books WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $title = $_POST['title'];
     $category = $_POST['category'];
    $author = $_POST['author'];

    if ($_FILES['new_pdf_file']['name']) {
        $pdf_name = time() . "_" . $_FILES['new_pdf_file']['name'];
        $target_dir = "../uploads/";
        $target_file = $target_dir . $pdf_name;

        if (move_uploaded_file($_FILES['new_pdf_file']['tmp_name'], $target_file)) {
            $sql_update = "UPDATE digital_books SET title=?, category=?, author=?, pdf_file=? WHERE id=?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("sssi", $title, $category, $author, $pdf_name, $book_id);
        } else {
            echo "<script>alert('Failed to upload file.');</script>";
        }
    } else {
        $sql_update = "UPDATE digital_books SET title=?, category=?, author=? WHERE id=?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("sssi", $title, $category, $author, $book_id);
    }

    if ($stmt_update->execute()) {
        echo "<script>alert('Digital book updated successfully!'); window.location.href='view-digital-book.php';</script>";
    } else {
        echo "<script>alert('Update failed.');</script>";
    }
}
?>

<?php include('include/header.php'); ?>
<style>
    .form-container {
        max-width: 700px;
        margin: 30px auto;
        background-color: #fff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
    }

    .form-container h4 {
        text-align: center;
        margin-bottom: 25px;
        color: #2c3e50;
    }

    .form-table {
        width: 100%;
    }

    .form-table td {
        padding: 10px;
        vertical-align: top;
    }

    .form-table input[type="text"],
    .form-table input[type="file"],
    .form-table textarea {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .form-table a {
        color: #2980b9;
        text-decoration: none;
    }

    .form-table button {
        background-color: #27ae60;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
    }

    .form-table button:hover {
        background-color: #219150;
    }
</style>

<div id="wrapper">
    <?php include('include/side-bar.php'); ?>
    <div id="content-wrapper">
        <div class="form-container">
            <h4>Edit Digital Book</h4>
            <form method="POST" enctype="multipart/form-data">
                <table class="form-table">
                    <tr>
                        <td><label for="title">Title:</label></td>
                        <td><input type="text" name="title" value="<?= htmlentities($book['title']) ?>" required></td>
                    </tr>

                    <tr>
                        <td><label for="category">Category:</label></td>
                        <td><input type="text" name="category" value="<?= htmlentities($book['category']) ?>" required></td>
                    </tr>

                    <tr>
                        <td><label for="author">Author:</label></td>
                        <td><input type="text" name="author" value="<?= htmlentities($book['author']) ?>" required></td>
                    </tr>
                    <tr>
                        <td><label>Current File:</label></td>
                        <td>
                            <a href="../uploads/<?= htmlentities($book['pdf_file']) ?>" target="_blank">View Current PDF</a>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Replace PDF (optional):</label></td>
                        <td><input type="file" name="new_pdf_file" accept="application/pdf"></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: center;">
                            <button type="submit" name="update">Update Book</button>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>
</div>
<?php include('include/footer.php'); ?>
