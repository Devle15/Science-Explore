<?php
include('../config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<body>
<div class="left-wrap">
            <div class="logo">My<span>Web</span></div>
            <div class="menu">
                
                <ul>
                    <li><i class="fa-solid fa-user"></i></li>
                    <li><a href="index.php?action=dashboard" style="color:rgb(236, 228, 228); text-decoration: none;">Trang chủ</a></li>
                </ul>
                <ul>
                    <li><i class="fa-solid fa-user"></i></li>
                    <li><a href="index.php?action=quanlyuser" style="color:rgb(236, 228, 228); text-decoration: none;">Quản lý người dùng</a></li>
                </ul>
                <ul>
                    <li><i class="fa-solid fa-rss"></i></li>

                    <li><a href="index.php?action=QLCTtintuc" style="color:rgb(236, 228, 228); text-decoration: none;">Quản lý chi tiết tin tức</a></li>

                </ul>
                <ul>
                    <li><i class="fa-solid fa-rss"></i></li>
 
                    <li><a href="index.php?action=quanlychitietbaiviet" style="color:rgb(236, 228, 228); text-decoration: none;">Quản lý chi tiết bài viết</a></li>

                </ul>
                <ul class="manh" style="margin-top:300px; ">
                    <li><i class="fa-solid fa-right-from-bracket"></i></li>
             
                    <li><a href="../../auth_project/logout.php" style="color:rgb(236, 228, 228); text-decoration: none;">Đăng xuất</a></li>

                </ul>    
            </div>
        </div>
</body>
</html>