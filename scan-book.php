<?php
include 'connection.php';
require_once 'vendor/autoload.php'; 
use Picqer\Barcode\BarcodeGeneratorPNG;

$book = null;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbnno = trim($_POST['isbnno']);

    if (!empty($isbnno)) {
        $query = mysqli_query($conn, "SELECT * FROM tbl_book WHERE isbnno = '$isbnno'");
        if (mysqli_num_rows($query) > 0) {
            $book = mysqli_fetch_assoc($query);

            // ✅ Generate barcode if not exists
            $barcodePath = 'barcodes/' . $book['isbnno'] . '.png';
            if (!file_exists($barcodePath)) {
                $generator = new BarcodeGeneratorPNG();
                file_put_contents($barcodePath, $generator->getBarcode($book['isbnno'], $generator::TYPE_CODE_128));
            }
        } else {
            $message = 'Book not found with ISBN/Book No: ' . htmlspecialchars($isbnno);
        }
    } else {
        $message = 'Please enter a Book No.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Scan Book Barcode</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; }
        label, input, button { font-size: 16px; }
        .details { margin-top: 20px; }
        .error { color: red; }
    </style>
</head>
<body>

<h2>📚 Scan Book Barcode</h2>
<form method="POST">
    <label for="isbnno">Scan or Enter Book No (e.g., BOOK1754533662):</label><br>
    <input type="text" name="isbnno" id="isbnno" required>
    <button type="submit">🔍 Search</button>
</form>

<?php if ($message): ?>
    <p class="error"><?php echo $message; ?></p>
<?php endif; ?>

<?php if ($book): ?>
    <div class="details">
        <h3>📘 Book Details</h3>
        <p><strong>Name:</strong> <?php echo $book['book_name']; ?></p>
        <p><strong>Author:</strong> <?php echo $book['author']; ?></p>
        <p><strong>Category:</strong> <?php echo $book['category']; ?></p>
        <p><strong>Publisher:</strong> <?php echo $book['publisher']; ?></p>
        <p><strong>Price:</strong> <?php echo $book['price']; ?></p>
        <p><strong>Availability:</strong>
            <?php echo ($book['availability'] == 1) ? 'Available' : 'Not Available'; ?>
        </p>
        <p><strong>Barcode Image:</strong><br>
            <?php
            $barcodeFile = 'barcodes/' . $book['isbnno'] . '.png';
            if (file_exists($barcodeFile)) {
                echo "<img src='$barcodeFile' width='200'>";
            } else {
                echo "Barcode image not found.";
            }
            ?>
        </p>
    </div>
<?php endif; ?>

</body>
</html>
