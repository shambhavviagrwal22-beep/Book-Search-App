<?php
require_once('includes/auth.php');
require_once('includes/db.php');
if (isLoggedIn()) { header('Location: index.php'); exit(); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $statement = mysqli_prepare($conn, 'SELECT id, name, password_hash FROM users WHERE email = ?');
        $user = false;
        if ($statement) {
            mysqli_stmt_bind_param($statement, 's', $email);
            mysqli_stmt_execute($statement);
            $user = mysqli_fetch_assoc(mysqli_stmt_get_result($statement));
        }
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: favourites.php');
            exit();
        }
        $error = 'Incorrect email address or password.';
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Log in | Book Finder</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="css/style.css"></head>
<body><?php include('includes/navbar.php'); ?>
<main class="auth-page"><div class="auth-card"><h2>Welcome back</h2><p class="text-muted">Log in to see the books you have saved.</p>
<?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<?php if ($message = flash('flash_error')): ?><div class="alert alert-warning"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>"><label class="form-label">Email address</label><input class="form-control mb-3" type="email" name="email" required autocomplete="email"><label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" required autocomplete="current-password"><button class="btn btn-primary w-100" type="submit">Log in</button></form><p class="mt-3 mb-0 text-center">New here? <a href="register.php">Create an account</a></p></div></main></body></html>
