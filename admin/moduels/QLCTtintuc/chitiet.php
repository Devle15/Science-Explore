<?php 
$mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}
if (!isset($_GET['id'])) {
    die("Thiếu tham số ID bài viết");
}

$article_id = $mysqli->real_escape_string($_GET['id']);

// Lấy thông tin bài viết
$sql = "SELECT * FROM tintucc WHERE idtintuc = '$article_id'";
$article = $mysqli->query($sql)->fetch_assoc();

// Lấy các block của bài viết
$sql = "SELECT * FROM chitiettintuc 
        WHERE idtintuc = '$article_id'
        ORDER BY sort_order ASC";
$blocks = $mysqli->query($sql);

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['title']) ?></title>
    <style>
        h1 {
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
            background-color: wheat;
        }
        .text-block {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 5px;
        }
        .image-block {
            margin-bottom: 30px;
            text-align: center;
        }
        .image-block img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }
        .caption {
            font-style: italic;
            color: #666;
            margin-top: 5px;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        img {
            width: 800px;
            height: 500px;
        }
    </style>
</head>
<body>
    <div class="container">

        <!-- ✅ THÔNG BÁO SAU XÓA BÌNH LUẬN -->
        <?php if (isset($_GET['msg'])): ?>
            <?php
                $msg = $_GET['msg'];
                $alert_class = '';
                $message = '';

                switch ($msg) {
                    case 'delete_success':
                        $alert_class = 'background-color: #d4edda; color: #155724; border-left: 5px solid #28a745;';
                        $message = '✅ Xóa bình luận thành công!';
                        break;
                    case 'delete_error':
                        $alert_class = 'background-color: #f8d7da; color: #721c24; border-left: 5px solid #dc3545;';
                        $message = '❌ Lỗi khi xóa bình luận!';
                        break;
                    case 'query_prepare_error':
                        $alert_class = 'background-color: #fff3cd; color: #856404; border-left: 5px solid #ffc107;';
                        $message = '⚠️ Lỗi truy vấn!';
                        break;
                    case 'invalid_request':
                        $alert_class = 'background-color: #fff3cd; color: #856404; border-left: 5px solid #ffc107;';
                        $message = '⚠️ Yêu cầu không hợp lệ!';
                        break;
                }
            ?>
            <div style="padding: 10px; margin: 20px 0; border-radius: 4px; font-weight: bold; <?= $alert_class ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <!-- ✅ HIỂN THỊ BÀI VIẾT -->
        <h1><?= htmlspecialchars($article['title']) ?></h1>
        
        <?php while ($block = $blocks->fetch_assoc()): ?>
            <?php if ($block['block_type'] === 'text'): ?>
                <div class="text-block">
                    <?= nl2br(htmlspecialchars($block['content'])) ?>
                </div> 
            <?php elseif ($block['block_type'] === 'image'): ?>
                <div class="image-block">
                    <img src="uploads/<?= htmlspecialchars($block['image_url']) ?>" 
                         alt="<?= htmlspecialchars($block['caption']) ?>">
                    <?php if (!empty($block['caption'])): ?>
                        <div class="caption"><?= htmlspecialchars($block['caption']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endwhile; ?>
        
        <div class="back-link">
            <a href="index.php?page=tintuc">Quay lại danh sách</a>
        </div>
    </div>
</body>
</html>
