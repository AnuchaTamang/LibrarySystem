<?php
require 'vendor/autoload.php'; // Adjust path if needed
include 'connection.php'; // Adjust path if needed

use Picqer\Barcode\BarcodeGeneratorPNG;

$generator = new BarcodeGeneratorPNG();

$query = mysqli_query($conn, "SELECT isbnno FROM tbl_book");
while ($row = mysqli_fetch_assoc($query)) {
    $isbn = $row['isbnno'];
    $filePath = 'barcodes/' . $isbn . '.png';

    if (!file_exists($filePath)) {
        file_put_contents($filePath, $generator->getBarcode($isbn, $generator::TYPE_CODE_128));
        echo "Generated: $filePath<br>";
    } else {
        echo "Exists: $filePath<br>";
    }
}
