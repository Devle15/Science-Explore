<?php 
session_start(); 
// echo password_hash('admin123', PASSWORD_DEFAULT);

$isRegisterForm = isset($_SESSION['error']) || isset($_SESSION['register_success']);

$hasRegisterError = isset($_SESSION['error']);
$registerSuccess = isset($_SESSION['register_success']);
?>
<?php
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_user'])) {
    $user_id = $_COOKIE['remember_user'];
    
    // Kiểm tra user_id có tồn tại trong database không
    $stmt = $conn->prepare("SELECT id, username, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($id, $username, $role);
    
    if ($stmt->fetch()) {
        $_SESSION['user_id'] = $id;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
    } else {
        // Nếu user không tồn tại, xóa cookie
        setcookie("remember_user", "", time() - 3600, "/");
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập / Đăng ký</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $registerSuccess ? 'success-message' : '' ?>">
<div class="container <?= $isRegisterForm ? 'active' : '' ?>">    
    <!-- Form Login -->
    <div class="form-box login">
        <form id="loginform" class="<?= (!$hasRegisterError && !$registerSuccess) ? 'active' : '' ?>" style="<?= $registerSuccess ? 'display: none;' : '' ?>" method="POST" action="login_process.php">        
            <h1>ĐĂNG NHẬP</h1>
            <div class="input-box">
                <input type="text" name="username" placeholder="Tên đăng nhập">
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Mật khẩu" autocomplete="off">
            </div>
            <div class="remember-box">
                <label><input type="checkbox" name="remember"> Ghi nhớ mật khẩu</label>
            </div>
            <button type="submit" class="btn">Đăng nhập</button>
            <?php if (isset($_SESSION['login_error'])) {
                echo '<div class="error">' . $_SESSION['login_error'] . '</div>';
                unset($_SESSION['login_error']);
            } ?>
        </form>
    </div>
    

    <!-- Form Register -->
    <div class="form-box register">
        <form id="registerform" class="<?= ($hasRegisterError && !$registerSuccess) ? 'active' : '' ?>" style="<?= $registerSuccess ? 'display: none;' : '' ?>" method="POST" action="register_process.php" autocomplete="off">        
            <h1>ĐĂNG KÝ</h1>
            <div class="input-box">
                <input type="text" name="full_name" placeholder="Họ và tên" value="<?= $_SESSION['old']['full_name'] ?? '' ?>">
                <div class="error"><?= $_SESSION['error']['full_name'] ?? '' ?></div>
            </div>
            <div class="input-box">
                <input type="text" name="username" placeholder="Tên đăng nhập" value="<?= $_SESSION['old']['username'] ?? '' ?>">
                <div class="error"><?= $_SESSION['error']['username'] ?? '' ?></div>
            </div><div class="input-box">
                <input type="password" name="password" placeholder="Mật khẩu">
                <div class="error"><?= $_SESSION['error']['password'] ?? '' ?></div>
            </div>
            <div class="input-box">
                <input type="password" name="confirm_password" placeholder="Nhập lại mật khẩu">
                <div class="error"><?= $_SESSION['error']['confirm_password'] ?? '' ?></div>
            </div>
            <div class="input-box">
                <input type="email" name="email" placeholder="Email" value="<?= $_SESSION['old']['email'] ?? '' ?>">
                <div class="error"><?= $_SESSION['error']['email'] ?? '' ?></div>
            </div>
            <button type="submit" class="btn">Đăng ký</button>
        </form>
    </div>
        
    <?php if ($registerSuccess): ?>
        <?php
            unset($_SESSION['register_success']); // xóa session ngay để tránh hiển thị lại
            // header("Refresh: 3; URL=login_process.php");  // chuyển hướng sau 3 giây
        ?>
        <style>
            body.success-message .form-box,
            body.success-message .toggle-box {
                visibility: hidden;
                opacity: 0;
                position: absolute;
                pointer-events: none;
            }

            body.success-message .success-message {
                position: relative;
                z-index: 10;
                text-align: center;
                margin: 80px auto;
            }
        </style>
            
        <div class="success-message" style="text-align: center; margin-top: 20px; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
            <p style="color: green; font-weight: bold; font-size: 18px;">Bạn đã đăng ký thành công!</p>
            <button onclick="showLoginForm()" style="margin-top: 10px; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Đăng nhập ngay
            </button>
        </div>
    <?php endif; ?>

    <div class="toggle-box">
        <div class="toggle-panel toggle-left">
            <h1>Xin chào!</h1>
            <p>Bạn chưa có tài khoản?</p>
            <button class="btn register-link" onclick="switchForm('registerform')">Đăng ký</button>
        </div>
        <div class="toggle-panel toggle-right">
            <h1>Xin chào!</h1>
            <p>Bạn đã có tài khoản?</p>        
            <button class="btn login-link" onclick="switchForm('loginForm')">Đăng nhập</button>
        </div>
    </div>
</div>

<script>
//     function switchForm(formId) {
//     document.getElementById('loginForm').classList.remove('active');
//     document.getElementById('registerForm').classList.remove('active');
//     document.getElementById(formId).classList.add('active');
// }

    const container = document.querySelector(".container");
    const registerBtn = document.querySelector(".register-link");
    const loginBtn = document.querySelector(".login-link");

    registerBtn.addEventListener("click", () => {
    container.classList.add("active");
    });

    loginBtn.addEventListener("click", () => {
    container.classList.remove("active");
    });

    function showLoginForm() {
        // Bỏ class ẩn body
        document.body.classList.remove("success-message");
        
        // Hiển thị lại form đăng nhập và toggle-box
        const loginForm = document.querySelector(".form-box.login form");
        loginForm.style.display = "block";
        
        // Ẩn thông báo thành công
        const successMessage = document.querySelector(".success-message");
        if (successMessage) {
            successMessage.style.display = "none";
        }
        
        // Đảm bảo container không có class active (để hiển thị form login)
        const container = document.querySelector(".container");
        container.classList.remove("active");
        
        // Đảm bảo form-box login hiển thị đúng
        const loginBox = document.querySelector(".form-box.login");
        loginBox.style.display = "flex";
        
        // Đảm bảo form-box register ẩn đi
        const registerBox = document.querySelector(".form-box.register");
        registerBox.style.display = "none";
    }

</script>
</body>
</html>
<?php
unset($_SESSION['error']);
unset($_SESSION['old']);
?>
