<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../signup.php");
    exit();
}

$email = trim($_POST["email"] ?? '');
$password = $_POST["password"] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['flash_error'] = 'Please provide a valid email address.';
    header("Location: ../signup.php");
    exit();
}

if (strlen($password) < 6) {
    $_SESSION['flash_error'] = 'Password must be at least 6 characters.';
    header("Location: ../signup.php");
    exit();
}

try {
    require_once 'db_conf.php';

    // Check duplicate
    $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $check->execute(['email' => $email]);
    if ($check->fetch()) {
        $_SESSION['flash_error'] = 'An account with that email already exists.';
        header("Location: ../signup.php");
        exit();
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $pdo->prepare('INSERT INTO users (email, password) VALUES (:email, :password)');
    $insert->execute(['email' => $email, 'password' => $hash]);

    $_SESSION['flash_success'] = 'Account created — you can now log in.';
    header("Location: ../test.php");
    exit();

} catch (PDOException $e) {
    $_SESSION['flash_error'] = 'Registration error: ' . $e->getMessage();
    header("Location: ../signup.php");
    exit();
}

