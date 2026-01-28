<?php
header('Content-Type: application/json');

// Kết nối CSDL
$mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
if ($mysqli->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Lỗi kết nối CSDL: ' . $mysqli->connect_error]);
    exit();
}

// Chỉ xử lý khi có POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article_id = trim($_POST['article_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    // Kiểm tra dữ liệu đầu vào
    if ($article_id === '' || $name === '' || $comment === '') {
        echo json_encode(['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin.']);
        exit();
    }

    // Chuẩn bị truy vấn và bind tham số
    $stmt = $mysqli->prepare("INSERT INTO comments (article_id, user_name, content, created_at) VALUES (?, ?, ?, NOW())");

    if ($stmt) {
        $stmt->bind_param("sss", $article_id, $name, $comment);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Bình luận đã được lưu.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Không thể lưu bình luận: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi chuẩn bị truy vấn: ' . $mysqli->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Yêu cầu không hợp lệ.']);
}

$mysqli->close();
