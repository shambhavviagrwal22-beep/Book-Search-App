<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "bookfinder";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// These tables are kept separate from the existing book catalogue so that a
// visitor's saved books always belong to their own account.
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS favourites (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    book_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_favourite (user_id, book_id),
    KEY user_favourites (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Older versions of this project used a users table with only email and
// PASSWORD. Migrate it in place so existing data is retained.
$userColumns = [];
$columnsResult = mysqli_query($conn, "SHOW COLUMNS FROM users");
while ($column = mysqli_fetch_assoc($columnsResult)) {
    $userColumns[strtolower($column['Field'])] = true;
}
if (!isset($userColumns['name'])) {
    mysqli_query($conn, "ALTER TABLE users ADD COLUMN name VARCHAR(100) NOT NULL DEFAULT 'Reader' AFTER id");
}
if (!isset($userColumns['password_hash'])) {
    mysqli_query($conn, "ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL AFTER email");
}

?>
