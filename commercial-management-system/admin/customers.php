<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php?message=Please login first!');
    exit();
}
include '../includes/header.php';
?>
<div class="container">
    <?php include 'customersCode.php'; ?>
</div>
<?php include '../includes/footer.php'; ?> 