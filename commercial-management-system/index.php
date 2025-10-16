<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Login</title>
</head>
<body>
    <header>
        <nav>
            <span class="logo">CMS</span>
            <a href="index.php">Home</a>
            <a href="index.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>
    <div class="container">
        <h2>Login</h2>
        <?php if (isset($_GET['message'])) echo '<p style="color:red;">'.htmlspecialchars($_GET['message']).'</p>'; ?>
        <form method="post" action="loginCode.php">
            <input type="text" name="username" placeholder="Username" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html> 