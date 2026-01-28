<?php
session_start();
session_unset();
session_destroy();
// Xóa cookie "remember_user" nếu có
if (isset($_COOKIE['remember_user'])) {
    setcookie("remember_user", "", time() - 3600, "/");
}

header("Location: ../index.php");
exit();

?>