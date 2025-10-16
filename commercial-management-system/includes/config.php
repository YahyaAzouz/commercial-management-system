<?php
// Database connection (for demonstration, not secure for production)
$conn = mysqli_connect("localhost", "root", "", "PFE");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?> 

<?php if (isset($_GET['message'])) echo '<p style="color:red;">'.$_GET['message'].'</p>'; ?> 

<link rel="stylesheet" href="/PFE/commercial-management-system/assets/css/style.css"> 