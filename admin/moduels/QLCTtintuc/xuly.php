<?php
$mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'], $_POST['article_id'])) {
    $id = intval($_GET['id']); // Chắc chắn là số nguyên
    $article_id = trim($_POST['article_id']);

    // Sử dụng prepared statement để tránh SQL Injection
    $stmt = $mysqli->prepare("DELETE FROM comments WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            // Xóa thành công
            header("Location: ../../../?page=tintuc&id=" . urlencode($article_id) . "&msg=delete_success");
        } else {
            // Xóa thất bại
            header("Location: ../../../?page=tintuc&id=" . urlencode($article_id) . "&msg=delete_error");
        }
        $stmt->close();
    } else {
        // Lỗi truy vấn
        header("Location: ../../../?page=tintuc&id=" . urlencode($article_id) . "&msg=query_prepare_error");
    }
} else {
    // Dữ liệu không hợp lệ
    header("Location: ../../../?page=tintuc&msg=invalid_request");
}

$mysqli->close();
