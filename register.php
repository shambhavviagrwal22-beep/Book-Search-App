<?php
require_once('includes/auth.php');
require_once('includes/db.php');
if (isLoggedIn()) { header('Location: index.php'); exit(); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? '')); $password = $_POST['password'] ?? '';
    if (!verifyCsrf()) $error = 'Your session expired. Please try again.';
    elseif (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) $error = 'Enter your name, a valid email, and a password of at least 8 characters.';
    else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $statement = mysqli_prepare($conn, 'INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        if ($statement === false) {
            $error = 'The account service is temporarily unavailable. Please try again.';
        } else {
            mysqli_stmt_bind_param($statement, 'sss', $name, $email, $hash);
        }
        if ($statement && mysqli_stmt_execute($statement)) {
            session_regenerate_id(true); $_SESSION['user_id'] = mysqli_insert_id($conn); $_SESSION['user_name'] = $name;
            header('Location: favourites.php'); exit();
        }
        if (!$error) $error = mysqli_errno($conn) === 1062 ? 'An account with this email already exists.' : 'We could not create your account. Please try again.';
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Create account | Book Finder</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="css/style.css"></head>
<body><?php include('includes/navbar.php'); ?><main class="auth-page"><div class="auth-card"><h2>Create your account</h2><p class="text-muted">Save books and revisit them anytime.</p><?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>"><label class="form-label">Name</label><input class="form-control mb-3" type="text" name="name" required maxlength="100" autocomplete="name"><label class="form-label">Email address</label><input class="form-control mb-3" type="email" name="email" required autocomplete="email"><label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" required minlength="8" autocomplete="new-password"><button class="btn btn-primary w-100" type="submit">Create account</button></form><p class="mt-3 mb-0 text-center">Already registered? <a href="login.php">Log in</a></p></div></main></body></html>
