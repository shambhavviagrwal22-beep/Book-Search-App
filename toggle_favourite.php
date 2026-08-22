<?php
require_once('includes/auth.php');
require_once('includes/db.php');
requireLogin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) { http_response_code(403); exit('Invalid request.'); }
$bookId = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);
if (!$bookId) { header('Location: favourites.php'); exit(); }
$checkBook = mysqli_prepare($conn, 'SELECT id FROM featured_books WHERE id = ?');
mysqli_stmt_bind_param($checkBook, 'i', $bookId); mysqli_stmt_execute($checkBook);
if (mysqli_num_rows(mysqli_stmt_get_result($checkBook)) === 0) { header('Location: favourites.php'); exit(); }
$check = mysqli_prepare($conn, 'SELECT id FROM favourites WHERE user_id = ? AND book_id = ?');
mysqli_stmt_bind_param($check, 'ii', $_SESSION['user_id'], $bookId); mysqli_stmt_execute($check);
if (mysqli_num_rows(mysqli_stmt_get_result($check))) {
    $delete = mysqli_prepare($conn, 'DELETE FROM favourites WHERE user_id = ? AND book_id = ?'); mysqli_stmt_bind_param($delete, 'ii', $_SESSION['user_id'], $bookId); mysqli_stmt_execute($delete);
} else {
    $insert = mysqli_prepare($conn, 'INSERT INTO favourites (user_id, book_id) VALUES (?, ?)'); mysqli_stmt_bind_param($insert, 'ii', $_SESSION['user_id'], $bookId); mysqli_stmt_execute($insert);
}
$returnTo = $_POST['return_to'] ?? 'favourites.php';
if (!preg_match('/^(book\.php\?id=\d+|favourites\.php)$/', $returnTo)) $returnTo = 'favourites.php';
header('Location: ' . $returnTo); exit();
?>
