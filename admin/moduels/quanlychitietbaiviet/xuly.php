<?php
// Thêm kết nối database
$mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}

// XÓA BÌNH LUẬN
if (isset($_GET['id'])) {
    $article_id = $mysqli->real_escape_string($_POST['article_id']);
    echo $article_id;
    $id = $mysqli->real_escape_string($_GET['id']);
    
    // Xóa dữ liệu từ database
    $sql_xoa = "DELETE FROM comments WHERE id = '$id'";
    if ($mysqli->query($sql_xoa)) {
        echo "Xóa bình luận thành công!";
        // Lấy tổng số bài viết
        $id=1;
        
        // header("Location: ../../../?page=chuyende&id=" . $id);
        header("Location: ../../../?page=chuyende&id=" . $article_id);
      
        exit();
    } else {
        die("Lỗi khi xóa bình luận: " . $mysqli->error);
    }
}

$mysqli->close();
?>