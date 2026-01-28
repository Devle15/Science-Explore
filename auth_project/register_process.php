<?php
session_start();
require_once 'config.php';

// Lưu lại dữ liệu cũ để hiển thị lại nếu có lỗi
$_SESSION['old'] = $_POST;

// Lấy dữ liệu từ form
$full_name = trim($_POST['full_name']);
$username = trim($_POST['username']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];
$email = trim($_POST['email']);

$errors = [];

// Kiểm tra dữ liệu rỗng
if (empty($full_name)) {
    $errors['full_name'] = 'Vui lòng nhập họ và tên.';
}
if (empty($username)) {
    $errors['username'] = 'Vui lòng nhập tên đăng nhập.';
}
if (empty($password)) {
    $errors['password'] = 'Vui lòng nhập mật khẩu.';
}
if (empty($email)) {
    $errors['email'] = 'Vui lòng nhập email.';
}

// Kiểm tra mật khẩu rỗng và quá ngắn
if (empty($password)) {
    $errors['password'] = 'Vui lòng nhập mật khẩu.';
} elseif (strlen($password) < 6) {
    $errors['password'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
}

// Kiểm tra xác nhận mật khẩu
if ($password !== $confirm_password) {
    $errors['confirm_password'] = 'Mật khẩu không khớp.';
}

// Kiểm tra định dạng email
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Email không hợp lệ.';
}

// Kiểm tra trùng username hoặc email
if (empty($errors)) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors['username'] = 'Tên đăng nhập hoặc email đã tồn tại.';
    }
    $stmt->close();
}

// Nếu có lỗi -> lưu lỗi và quay về form đăng ký
if (!empty($errors)) {
    $_SESSION['error'] = $errors;
    header("Location: login_register.php");
    exit();
}

// Nếu không có lỗi -> lưu vào DB
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (full_name, username, password, email, role) VALUES (?, ?, ?, ?, 'user')");
$stmt->bind_param("ssss", $full_name, $username, $hashed_password, $email);
$stmt->execute();
$stmt->close();

// Xóa dữ liệu cũ và hiển thị thông báo
unset($_SESSION['old']);
$_SESSION['register_success'] = "Đăng ký thành công!";
header("Location: login_register.php");
exit();
