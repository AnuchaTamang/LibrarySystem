<?php
include '../connection.php';
require '../vendor/autoload.php'; // Composer autoloader
use Picqer\Barcode\BarcodeGeneratorPNG;

session_start();
if (!isset($_SESSION['id']) || !isset($_SESSION['name'])) {
    header("Location: index.php");
    exit();
}

$name = $_SESSION['name']; 
$id = $_SESSION['id'];

if (isset($_REQUEST['sbt-book-btn'])) {
    $book_name = trim($_POST['book_name']);
    $category_name = $_POST['category_name'];
    $isbn = $_POST['isbn'];
    $author_name = $_POST['author_name'];
    $publisher_name = $_POST['publisher_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $availability = $_POST['availability'];

    // Check for duplicates
    $threshold = 80;
    $isDuplicate = false;
    $similarMatch = '';

    $fetch_books = mysqli_query($conn, "SELECT book_name, author, publisher FROM tbl_book");
    while ($row = mysqli_fetch_assoc($fetch_books)) {
        $bookPercent = 0;
        $authorPercent = 0;
        $publisherPercent = 0;

        similar_text(strtolower($book_name), strtolower($row['book_name']), $bookPercent);
        similar_text(strtolower($author_name), strtolower($row['author']), $authorPercent);
        similar_text(strtolower($publisher_name), strtolower($row['publisher']), $publisherPercent);

        if ($bookPercent >= $threshold && $authorPercent >= $threshold && $publisherPercent >= $threshold) {
            $isDuplicate = true;
            $similarMatch = "Same Book, Author, and Publisher: \"{$row['book_name']}\", \"{$row['author']}\", \"{$row['publisher']}\"";
            break;
        }

        if ($bookPercent >= $threshold && $authorPercent >= $threshold) {
            $isDuplicate = true;
            $similarMatch = "Same Book and Author (Publisher may differ): \"{$row['book_name']}\", \"{$row['author']}\"";
            break;
        }

        $inputWords = array_unique(explode(" ", strtolower($book_name)));
        $dbWords = array_unique(explode(" ", strtolower($row['book_name'])));
        $commonWords = array_intersect($inputWords, $dbWords);
        $overlapPercent = (count($commonWords) / max(count($dbWords), 1)) * 100;

        if (($overlapPercent >= $threshold && $authorPercent >= $threshold) ||
            (count($inputWords) < count($dbWords) && $overlapPercent >= 50 && $authorPercent >= $threshold)) {
            $isDuplicate = true;
            $similarMatch = "Book with similar words and same Author: \"{$row['book_name']}\", \"{$row['author']}\"";
            break;
        }
    }

    if ($isDuplicate) {
        echo "<script>alert('Book NOT added. Similar entry exists:\\n$similarMatch');</script>";
    } else {
        // Generate barcode
        $barcode = 'BOOK' . time();
        $generator = new BarcodeGeneratorPNG();
        $barcodeData = $generator->getBarcode($barcode, $generator::TYPE_CODE_128);

        $barcodeFolder = '../barcodes/';
        if (!is_dir($barcodeFolder)) {
            mkdir($barcodeFolder, 0777, true);
        }
        file_put_contents($barcodeFolder . $barcode . '.png', $barcodeData);

        // Insert book with barcode
        $insert_book = mysqli_query($conn, "INSERT INTO tbl_book 
            SET book_name='$book_name', category='$category_name', isbnno='$isbn', 
                author='$author_name', publisher='$publisher_name', price='$price', 
                quantity='$quantity', availability='$availability', barcode='$barcode'");

        if ($insert_book) {
            echo "<script>alert('Book added successfully.');</script>";
        } else {
            echo "<script>alert('Failed to add book.');</script>";
        }
    }
}
?>

<?php include('include/header.php'); ?>
<div id="wrapper">
<?php include('include/side-bar.php'); ?>

<div id="content-wrapper">
  <div class="container-fluid">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="#">Add Book</a>
      </li>
    </ol>

    <div class="card mb-3">
      <form method="post" class="form-valide">
        <div class="card-body">
          <!-- Book form fields -->
          <?php
          function inputGroup($label, $name, $type = 'text', $required = true) {
              $req = $required ? 'required' : '';
              echo "
              <div class='form-group row'>
                <label class='col-lg-4 col-form-label'>$label <span class='text-danger'>*</span></label>
                <div class='col-lg-6'>
                  <input type='$type' name='$name' class='form-control' placeholder='Enter $label' $req>
                </div>
              </div>";
          }

          inputGroup('Book Name', 'book_name');
          ?>
          <div class="form-group row">
            <label class="col-lg-4 col-form-label">Category <span class="text-danger">*</span></label>
            <div class="col-lg-6">
              <select class="form-control" name="category_name" required>
                <option value="">Select Category</option>
                <?php 
                  $fetch_category = mysqli_query($conn, "SELECT * FROM tbl_category WHERE status=1");
                  while($row = mysqli_fetch_array($fetch_category)) {
                    echo "<option>{$row['category_name']}</option>";
                  }
                ?>
              </select>
            </div>
          </div>
          <?php
          inputGroup('Book No', 'isbn');
          inputGroup('Author', 'author_name');
          inputGroup('Publisher', 'publisher_name');
          inputGroup('Price', 'price');
          inputGroup('Quantity', 'quantity');
          ?>
          <div class="form-group row">
            <label class="col-lg-4 col-form-label">Availability <span class="text-danger">*</span></label>
            <div class="col-lg-6">
              <select class="form-control" name="availability" required>
                <option value="">Select Status</option>
                <option value="1">Available</option>
                <option value="0">Not Available</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-lg-8 ml-auto">
              <button type="submit" name="sbt-book-btn" class="btn btn-primary">Submit</button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include('include/footer.php'); ?>
