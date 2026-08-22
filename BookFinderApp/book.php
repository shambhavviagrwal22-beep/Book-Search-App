

<?php

include("includes/db.php");

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM featured_books WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Book Not Found";
    exit();
}

$book = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $book['title']; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<?php include("includes/navbar.php"); ?>

<div class="container mt-5 mb-5">

<div class="row">

<!-- Book Image -->

<div class="col-md-4 text-center">

<img src="<?php echo $book['image']; ?>"
class="img-fluid rounded shadow"
style="max-height:500px;">

</div>

<!-- Book Details -->

<div class="col-md-8">

<h2 class="mb-3">
<?php echo $book['title']; ?>
</h2>

<hr>

<p>
<strong>Author :</strong>
<?php echo $book['author']; ?>
</p>

<p>
<strong>Genre :</strong>
<?php echo $book['genre']; ?>
</p>

<p>
<strong>Description :</strong>
</p>

<p>
<?php echo $book['description']; ?>
</p>

<div class="mt-4">

<a
href="https://www.google.com/search?q=<?php echo urlencode($book['title']); ?>+book+reviews"
target="_blank"
class="btn btn-primary me-2">

<i class="bi bi-star-fill"></i>
Read Reviews

</a>

<a
href="https://www.google.com/search?q=<?php echo urlencode($book['title']); ?>+buy+book"
target="_blank"
class="btn btn-success me-2">

<i class="bi bi-cart-fill"></i>
Buy Book

</a>

<a href="index.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>
Back

</a>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>