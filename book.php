
<?php
include("includes/db.php");
include("includes/auth.php");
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
$isFavourite = false;
if (isLoggedIn()) {
    $favouriteQuery = mysqli_prepare($conn, "SELECT id FROM favourites WHERE user_id = ? AND book_id = ?");
    mysqli_stmt_bind_param($favouriteQuery, "ii", $_SESSION['user_id'], $book['id']);
    mysqli_stmt_execute($favouriteQuery);
    $isFavourite = mysqli_num_rows(mysqli_stmt_get_result($favouriteQuery)) > 0;
}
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
<img src="<?php echo htmlspecialchars($book['image']); ?>"
class="img-fluid rounded shadow"
alt="<?php echo htmlspecialchars($book['title']); ?> cover"
style="max-height:500px;"
onerror="this.onerror=null;this.src='assets/book-cover-placeholder.svg';">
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
<?php if (isLoggedIn()): ?>
<form action="toggle_favourite.php" method="post" class="d-inline">
<input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
<input type="hidden" name="book_id" value="<?php echo (int)$book['id']; ?>">
<input type="hidden" name="return_to" value="book.php?id=<?php echo (int)$book['id']; ?>">
<button type="submit" class="btn <?php echo $isFavourite ? 'btn-danger' : 'btn-outline-danger'; ?> me-2">
<i class="bi <?php echo $isFavourite ? 'bi-heart-fill' : 'bi-heart'; ?>"></i>
<?php echo $isFavourite ? 'Remove favourite' : 'Add to favourites'; ?>
</button>
</form>
<?php else: ?>
<a href="login.php" class="btn btn-outline-danger me-2"><i class="bi bi-heart"></i> Log in to favourite</a>
<?php endif; ?>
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
