<?php
require_once 'includes/config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    if ($username == '' || $password == '' || $confirm == '') {
        $message = 'All fields are required!';
    } elseif ($password !== $confirm) {
        $message = 'Passwords do not match!';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $message = 'Username already exists!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->bind_param('ss', $username, $hash);
            if ($stmt->execute()) {
                $message = 'Registration successful! You can now login.';
            } else {
                $message = 'Registration failed!';
            }
        }
        $stmt->close();
    }
}
header('Location: register.php?message=' . urlencode($message));
exit(); 