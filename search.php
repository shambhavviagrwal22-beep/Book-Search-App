<?php
include("includes/db.php");
if (!isset($_GET['q']) || trim($_GET['q']) == "") {
    header("Location: index.php");
    exit();
}
$search = mysqli_real_escape_string($conn, trim($_GET['q']));
$sql = "SELECT * FROM featured_books
        WHERE title LIKE '%$search%'
        OR author LIKE '%$search%'
        OR genre LIKE '%$search%'";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en"> 
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Search Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container mt-5">
<h2 class="text-center mb-4">
Search Results for "<?php echo htmlspecialchars($search); ?>"
</h2>
<div class="row">
<?php
if(mysqli_num_rows($result)>0){
while($row=mysqli_fetch_assoc($result)){
?>
<div class="col-md-4 mb-4">
<div class="card h-100 shadow">
<img src="<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['title']); ?> cover" style="height:300px;object-fit:cover;" onerror="this.onerror=null;this.src='assets/book-cover-placeholder.svg';">
<div class="card-body">
<h5><?php echo $row['title']; ?></h5>
<p><strong>Author:</strong> <?php echo $row['author']; ?></p>
<p><strong>Genre:</strong> <?php echo $row['genre']; ?></p>
<a href="book.php?id=<?php echo $row['id']; ?>" class="btn btn-primary w-100">
View Details
</a>
</div>
</div>
</div>
<?php
}
}else{
echo "<h4 class='text-center text-danger'>No books found.</h4>";
}
?>
</div>
<div class="text-center mt-4">
<a href="index.php" class="btn btn-secondary">
← Back to Home
</a>
</div>
</div>
</body>
</html>
