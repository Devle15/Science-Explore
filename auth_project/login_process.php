<?php
session_start([
    'cookie_lifetime' => 0, // Session chỉ tồn tại đến khi đóng trình duyệt
]);
require_once 'config.php';

$username = trim($_POST['username']);
$password = $_POST['password'];
$remember = isset($_POST['remember']);

if (empty($username) || empty($password)) {
    $_SESSION['login_error'] = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.";
    header("Location: login_register.php");
    exit();
}

// Kiểm tra thông tin đăng nhập
$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 1) {
    $stmt->bind_result($id, $usernameFromDB, $hashed_password, $role);
    $stmt->fetch();

    if (password_verify($password, $hashed_password)) {
        // Luôn luôn set session (dù có tích checkbox hay không)
        $_SESSION['user_id'] = $id;
        $_SESSION['role'] = $role;
        $_SESSION['username'] = $usernameFromDB;

        // Xử lý cookie "Ghi nhớ đăng nhập"
        if ($remember) {
            // Nếu tích checkbox: lưu cookie 7 ngày
            setcookie("remember_user", $id, time() + (86400 * 7), "/");
        } else {
            // Nếu KHÔNG tích: xóa cookie ngay lập tức
            if (isset($_COOKIE['remember_user'])) {
                setcookie("remember_user", "", time() - 3600, "/");
            }
        }

        // Điều hướng theo role
        if ($role == 'admin') {
            header("Location: ../admin/moduels/index.php");
        } else {
            header("Location: ../index.php");
        }
        exit();
    } else {
        $_SESSION['login_error'] = "Mật khẩu không đúng.";
    }
} else {
    $_SESSION['login_error'] = "Tài khoản không tồn tại.";
}
$stmt->close();

header("Location: login_register.php");
exit();
?>