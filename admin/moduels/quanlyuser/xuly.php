<?php
include('../../config.php');

// Kiểm tra kết nối
if (!isset($mysqli)) {
    $mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
    if ($mysqli->connect_error) {
        die("Kết nối thất bại: " . $mysqli->connect_error);
    }
}

// THÊM USER
if (isset($_POST['themuser'])) {
    $full_name = mysqli_real_escape_string($mysqli, $_POST['full_name']);
    $username = mysqli_real_escape_string($mysqli, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Mã hóa mật khẩu
    $email = mysqli_real_escape_string($mysqli, $_POST['email']);
    $role = mysqli_real_escape_string($mysqli, $_POST['role']);

    $sql_them = "INSERT INTO users (full_name, username, `password`, email, `role`) 
                 VALUES ('$full_name', '$username', '$password', '$email', '$role')";

    mysqli_query($mysqli, $sql_them);
    header('Location: ../index.php?action=quanlyuser');
    exit();
}

// XÓA USER
elseif (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($mysqli, $_GET['id']);
    $sql_xoa = "DELETE FROM users WHERE id = '$id' LIMIT 1";
    mysqli_query($mysqli, $sql_xoa);
    header('Location: ../index.php?action=quanlyuser');
    exit();
}

// SỬA USER
elseif (isset($_POST['suauser'])) {
    $id = mysqli_real_escape_string($mysqli, $_POST['id']);
    $full_name = mysqli_real_escape_string($mysqli, $_POST['full_name']);
    $username = mysqli_real_escape_string($mysqli, $_POST['username']);
    $email = mysqli_real_escape_string($mysqli, $_POST['email']);
    $role = mysqli_real_escape_string($mysqli, $_POST['role']);

    // Nếu có nhập mật khẩu mới thì mã hóa và cập nhật
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql_sua = "UPDATE users SET 
                        full_name = '$full_name',
                        username = '$username',
                        `password` = '$password',
                        email = '$email',
                        `role` = '$role'
                    WHERE id = '$id'";
    } else {
        // Không thay đổi mật khẩu
        $sql_sua = "UPDATE users SET 
                        full_name = '$full_name',
                        username = '$username',
                        email = '$email',
                        `role` = '$role'
                    WHERE id = '$id'";
    }

    $result = mysqli_query($mysqli, $sql_sua);

    if ($result) {
        header('Location: ../index.php?action=quanlyuser');
    } else {
        echo "Lỗi cập nhật: " . mysqli_error($mysqli);
    }
    exit();
} else {
    echo "Không nhận được dữ liệu hợp lệ.";
}
?>
