<?php require_once(__DIR__ . '/auth.php'); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
<div class="container">
<a class="navbar-brand fw-bold" href="index.php">
📚 Book Finder
</a>
<button class="navbar-toggler" type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarNav">
<ul class="navbar-nav ms-auto align-items-lg-center navbar-menu">
<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>
<li class="nav-item">
<a class="nav-link" href="#searchSection">Search</a>
</li>
<li class="nav-item">
<a class="nav-link" href="#about">About</a>
</li>
<?php if (isLoggedIn()): ?>
<li class="nav-item">
<a class="nav-link" href="favourites.php">♡ Favourites</a>
</li>
<li class="nav-item">
<span class="navbar-text nav-user">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
</li>
<li class="nav-item">
<a class="nav-link" href="logout.php">Log out</a>
</li>
<?php else: ?>
<li class="nav-item">
<a class="nav-link" href="login.php">Log in</a>
</li>
<li class="nav-item">
<a class="btn btn-warning btn-sm nav-register" href="register.php">Create account</a>
</li>
<?php endif; ?>
</ul>
</div>
</div>
</nav>
