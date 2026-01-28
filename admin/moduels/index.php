<?php
session_start();

// Kiểm tra đăng nhập và quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Kết nối database - Nên tách ra file config riêng
$mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
if ($mysqli->connect_error) {
    die("Lỗi kết nối database: " . $mysqli->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Admin - Science Explore</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="container">
        <?php include_once('menu.php'); ?>
        
        <div class="right-wrap">
            <?php include_once('main.php'); ?>
        </div>
    </div>
</body>
</html>