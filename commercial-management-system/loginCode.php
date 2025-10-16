<?php
session_start();
require_once 'includes/config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = $conn->prepare('SELECT id, password, role FROM users WHERE username = ?');
    if ($stmt === false) {
        $message = 'Database error: failed to prepare statement.';
        header('Location: index.php?message=' . urlencode($message));
        exit();
    }
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hash, $role);
        $stmt->fetch();
        if (password_verify($password, $hash)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;
            header('Location: admin/dashboard.php');
            exit();
        } else {
            $message = 'Invalid username or password!';
        }
    } else {
        $message = 'Invalid username or password!';
    }
    $stmt->close();
} else {
    $message = 'Please submit the login form.';
}
header('Location: index.php?message=' . urlencode($message));
exit(); 