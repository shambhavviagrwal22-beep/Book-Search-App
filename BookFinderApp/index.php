<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Finder</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">

</head>

<body>

<?php include("includes/navbar.php"); ?>

<section class="hero" id="searchSection">

<div class="container text-center">

<h1 class="display-4">Find Your Next Favorite Book</h1>

<p class="lead">
Search books by Title, Author, Genre or ISBN.
</p>

        <form action="search.php" method="GET" class="mt-4">

            <div class="row justify-content-center">

                <div class="col-md-7">

                    <input
                        type="text"
                        name="q"
                        class="form-control form-control-lg"
                        placeholder="Search books..."
                        required>

                </div>

                <div class="col-md-2 mt-3 mt-md-0">

                    <button type="submit" class="btn btn-warning btn-lg w-100">
                        🔍 Search
                    </button>

                </div>

            </div>

        </form>

    </div>

</section>

<section class="container mt-5">

<h2 class="text-center mb-4">Popular Categories</h2>

<div class="text-center">

<button class="btn btn-outline-primary m-2">Fiction</button>

<button class="btn btn-outline-primary m-2">Science</button>

<button class="btn btn-outline-primary m-2">Technology</button>

<button class="btn btn-outline-primary m-2">History</button>

<button class="btn btn-outline-primary m-2">Romance</button>

<button class="btn btn-outline-primary m-2">Mystery</button>

</div>

</section>

<!-- Featured Books -->

<section class="container mt-5">

<h2 class="text-center mb-4">Featured Books</h2>

<div class="row">

<?php

include("includes/db.php");

$sql="SELECT * FROM featured_books";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="col-md-4 mb-4">

<div class="card h-100 shadow">

<img src="<?php echo $row['image']; ?>" class="card-img-top" style="height:300px;object-fit:cover;">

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

?>

</div>

</section>


<section class="container mt-5">

<h2 class="text-center mb-4">Why Choose Book Finder?</h2>

<div class="row">

<div class="col-md-4">

<div class="card p-3 text-center">

<h2>📚</h2>

<h5>Large Collection</h5>

<p>Search books from different categories.</p>

</div>

</div>

<div class="col-md-4">

<div class="card p-3 text-center">

<h2>⚡</h2>

<h5>Fast Search</h5>

<p>Quickly find books by title, author or genre.</p>

</div>

</div>

<div class="col-md-4">

    <div class="card p-3 text-center">

        <h3>📖</h3>

        <h5>Book Details</h5>

        <p>View detailed information about every book including author, genre, description and a direct buy link.</p>

    </div>

</div>

</div>

</section>

<section class="container text-center mt-5 mb-5">

<blockquote class="blockquote">

<p>"A reader lives a thousand lives before he dies."</p>

<footer class="blockquote-footer">George R. R. Martin</footer>

</blockquote>

</section>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>