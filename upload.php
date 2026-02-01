<?php
include 'header.php';
include 'functions.php';


$message = "";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
try {
$fileName = uploadPortfolioFile($_FILES['portfolio']);
$message = "File uploaded successfully: $fileName";
} catch (Exception $e) {
$message = "Error: " . $e->getMessage();
}
}
?>
<h3>Upload Portfolio File</h3>
<form method="post" enctype="multipart/form-data">
Select File: <input type="file" name="portfolio"><br><br>
<input type="submit" value="Upload">
</form>


<p><?php echo $message; ?></p>


<?php include 'footer.php'; ?>