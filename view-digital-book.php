<?php
session_start();
include('connection.php');

if (!isset($_SESSION['user_name'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "Invalid book ID.";
    exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM digital_books WHERE id = $id");
$row = mysqli_fetch_assoc($result);
if (!$row) {
    echo "Book not found.";
    exit;
}

$pdfPath ='uploads/'.$row['pdf_file'];
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($row['title']); ?> - View</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
        }
        iframe {
            width: 100%;
            height: 100vh;
            border: none;
        }
    </style>
</head>
<body oncontextmenu="return false">

<iframe
    src="<?php echo $pdfPath; ?>#toolbar=0&navpanes=0&scrollbar=0"
    allow="fullscreen"
></iframe>

<script>
// Disable keyboard shortcuts like Ctrl+P, Ctrl+S, F12
document.addEventListener('keydown', function (e) {
    if (
        (e.ctrlKey && ['p', 's', 'u'].includes(e.key.toLowerCase())) ||
        e.key === 'F12'
    ) {
        e.preventDefault();
    }
});
</script>

</body>
</html>
