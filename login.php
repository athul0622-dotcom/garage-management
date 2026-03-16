<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Credentials stored in config (in production, use hashed passwords in a DB)
$valid_username = 'admin';
$valid_password = '1234';

if ($username === $valid_username && $password === $valid_password) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_user']      = $username;
    header('Location: ../index.php#admin');
} else {
    header('Location: ../index.php?login=fail#admin');
}
exit;
