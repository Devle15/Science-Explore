<?php 
$mysqli = new mysqli("db", "root", "123123", "web-explore");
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
$result = $mysqli->query($sql);
$row = $result->fetch_assoc();
$hinhanh = $row['hinhanh'];

// Lấy các block của bài viết
$sql = "SELECT * FROM chitiettintuc
        WHERE idtintuc = '$article_id'
        ORDER BY sort_order ASC";
$blocks = $mysqli->query($sql);

// $sql_danhmuc = "SELECT * FROM danhmucc WHERE iddanhmuc = '$article_id'";
// $query_danhmuc = mysqli_query($mysqli, $sql_danhmuc);
// $danhmuc = $mysqli->query($sql_danhmuc)->fetch_assoc();
$mysqli->close();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['title']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .anhcodinh img {
    width: 1000px;
    height: 400px;
    object-fit: cover; /* Đảm bảo hình ảnh không bị méo, cắt tỉa hợp lý */
    border-radius: 8px; /* Bo góc cho hình ảnh */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Thêm bóng để tạo chiều sâu */
    transition: transform 0.3s ease; /* Hiệu ứng phóng to khi hover */
}

.anhcodinh img:hover {
    transform: scale(1.05); /* Phóng to nhẹ khi hover */
}
        :root {
            --primary-color: #3a86ff;
            --secondary-color: #8338ec;
            --accent-color: #ff006e;
            --light-bg: #f8f9fa;
            --dark-bg: #212529;
            --success-color: #38b000;
            --warning-color: #ffbe0b;
            --error-color: #ff5a5f;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-400: #ced4da;
            --gray-500: #adb5bd;
            --gray-600: #6c757d;
            --gray-700: #495057;
            --gray-800: #343a40;
            --gray-900: #212529;
        }

        /* body {
            font-family: 'Open Sans', sans-serif;
            line-height: 1.6;
            color: var(--gray-800);
            background-color: #fff;
            margin: 0;
            padding: 0;
        } */

        .container {
            margin-left: 191px;
            max-width: 900px;
            /* margin: 0 auto; */
            padding: 0 20px;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
        }

        h1 {
            color: var(--gray-900);
            border-bottom: 1px solid var(--gray-300);
            padding-bottom: 10px;
            margin-top: 30px;
            margin-bottom: 20px;
        }

        h2 {
            color: var(--gray-800);
            margin-top: 30px;
            margin-bottom: 20px;
        }

        /* Styles for Text Blocks */
        .text-block-modern {
            margin-bottom: 25px;
            padding: 20px 25px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            line-height: 1.8;
        }

        .text-block-minimal {
            margin-bottom: 25px;
            padding: 5px 0;
            border-left: none;
            line-height: 1.8;
        }

        .text-block-card {
            margin-bottom: 25px;
            padding: 25px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border-top: 4px solid var(--primary-color);
        }

        .text-block-feature {
            margin-bottom: 25px;
            padding: 25px;
            background-color: var(--gray-100);
            border-radius: 12px;
            position: relative;
        }

        .text-block-feature:before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            opacity: 0.1;
            border-radius: 12px;
            z-index: -1;
        }

        .text-block-elegant {
            margin-bottom: 25px;
            padding: 20px 25px;
            background-color: white;
            border-left: 3px solid var(--accent-color);
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }

        /* Styles for Image Blocks */
        .image-container {
            margin-bottom: 30px;
            text-align: center;
        }

        .image-standard img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .image-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .image-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .image-card img {
            width: 100%;
            height: auto;
            object-fit: cover;
            display: block;
        }

        .image-card .caption {
            padding: 15px 20px;
            font-size: 0.95em;
            color: var(--gray-700);
        }

        .image-modern {
            position: relative;
        }

        .image-modern img {
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .image-modern:hover img {
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .image-gradient {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }

        .image-gradient img {
            width: 100%;
            display: block;
            transition: transform 0.5s ease;
        }

        .image-gradient:hover img {
            transform: scale(1.05);
        }

        .image-gradient::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 30%;
            background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
            border-radius: 0 0 12px 12px;
        }

        .image-gradient .caption {
            position: absolute;
            bottom: 15px;
            left: 20px;
            right: 20px;
            color: white;
            z-index: 1;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }

        .image-artistic {
            position: relative;
            padding: 10px;
            background-color: white;
            border-radius: 4px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transform: rotate(-1deg);
            transition: transform 0.3s ease;
        }

        .image-artistic img {
            width: 100%;
            border-radius: 2px;
            transition: filter 0.3s ease;
        }

        .image-artistic:hover {
            transform: rotate(0deg);
        }

        .image-artistic:hover img {
            filter: brightness(1.05);
        }

        .image-artistic .caption {
            text-align: center;
            margin-top: 10px;
            font-style: italic;
            color: var(--gray-600);
        }

        .image-full-width {
            margin-left: -20px;
            margin-right: -20px;
            margin-bottom: 30px;
        }

        .image-full-width img {
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        .image-full-width .caption {
            text-align: center;
            margin-top: 10px;
            color: var(--gray-600);
            padding: 0 20px;
        }

        .caption {
            font-style: italic;
            color: var(--gray-600);
            margin-top: 10px;
            font-size: 0.95em;
            text-align: center;
        }

        /* Comments section styling */
        .comments-section {
            /* margin-left: -343px; */
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid var(--gray-300);
        }

        .comment-form {
            margin-bottom: 30px;
            background-color: var(--gray-100);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--gray-700);
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--gray-300);
            border-radius: 8px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            font-family: inherit;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(58, 134, 255, 0.15);
            outline: none;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background-color: #2a75ef;
            transform: translateY(-2px);
        }

        .btn:active {
            transform: translateY(0);
        }

        .comments-list {
            margin-top: 30px;
        }

        .comment {
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--gray-200);
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .comment-header strong {
            color: var(--gray-800);
            font-weight: 600;
        }

        .comment-date {
            font-size: 0.85em;
            color: var(--gray-500);
        }

        .comment-content {
            line-height: 1.6;
            color: var(--gray-700);
        }

        .delete-comment {
            background: none;
            border: none;
            color: var(--primary-color);
            cursor: pointer;
            padding: 0;
            font-size: 0.9em;
            transition: color 0.3s ease;
        }

        .delete-comment:hover {
            color: var(--error-color);
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
        }

        .alert-success {
            background-color: rgba(56, 176, 0, 0.1);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }

        .alert-danger {
            background-color: rgba(255, 90, 95, 0.1);
            color: var(--error-color);
            border-left: 4px solid var(--error-color);
        }

        .back-link {
            /* margin-left: -343px; */
            display: inline-block;
            margin-top: 30px;
            margin-bottom: 30px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
            font-family: 'Montserrat', sans-serif;
        }

        .back-link:hover {
            color: var(--secondary-color);
        }

        @media (max-width: 768px) {
            .image-full-width {
                margin-left: -15px;
                margin-right: -15px;
            }
            
            .text-block-modern, 
            .text-block-card, 
            .text-block-feature, 
            .text-block-elegant {
                padding: 15px 20px;
            }
            
            .image-card .caption {
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?= htmlspecialchars($article['title']) ?></h1>
        <?php 
        // while ($danhmuc = $danhmuc->fetch_asoc()):
            ?>
            <div class="anhcodinh">
            <img src="admin/moduels/QLCTtintuc/uploads/<?= htmlspecialchars($row['hinhanh']) ?>" alt="">
        <!-- </div> -->
        <?php 
        // endwhile; 
        ?>
        <?php 
        $textStyles = ['text-block-modern', 'text-block-minimal', 'text-block-card', 'text-block-feature', 'text-block-elegant'];
        $imageStyles = ['image-standard', 'image-card', 'image-modern', 'image-gradient', 'image-artistic', 'image-full-width'];
        $lastTextStyle = -1;
        $lastImageStyle = -1;
        $imageCounter = 0;
        
        while ($block = $blocks->fetch_assoc()): 

            if ($block['block_type'] === 'text'): 
                // Chọn ngẫu nhiên một kiểu cho khối văn bản, tránh lặp lại kiểu liền kề
                do {
                    $currentTextStyle = rand(0, count($textStyles) - 1);
                } while ($currentTextStyle == $lastTextStyle);
                $lastTextStyle = $currentTextStyle;
        ?>
                <div class="<?= $textStyles[$currentTextStyle] ?>">
                    <?= nl2br(htmlspecialchars($block['content'])) ?>
                </div>
        <?php elseif ($block['block_type'] === 'image'): 
                // Chọn ngẫu nhiên một kiểu cho khối hình ảnh, tránh lặp lại kiểu liền kề
                do {
                    $currentImageStyle = rand(0, count($imageStyles) - 1);
                } while ($currentImageStyle == $lastImageStyle);
                $lastImageStyle = $currentImageStyle;
                $imageCounter++;
                
                // Đặc biệt xử lý cho các kiểu hình ảnh khác nhau
                if ($imageStyles[$currentImageStyle] === 'image-card'):
        ?>
                <div class="image-container">
                    <div class="<?= $imageStyles[$currentImageStyle] ?>">
                        <img src="admin/moduels/QLCTtintuc/uploads/<?= htmlspecialchars($block['image_url']) ?>" 
                             alt="<?= htmlspecialchars($block['caption']) ?>">
                        <?php if (!empty($block['caption'])): ?>
                            <div class="caption"><?= htmlspecialchars($block['caption']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php elseif ($imageStyles[$currentImageStyle] === 'image-gradient'): ?>
                <div class="image-container">
                    <div class="<?= $imageStyles[$currentImageStyle] ?>">
                        <img src="admin/moduels/QLCTtintuc/uploads/<?= htmlspecialchars($block['image_url']) ?>" 
                             alt="<?= htmlspecialchars($block['caption']) ?>">
                        <?php if (!empty($block['caption'])): ?>
                            <div class="caption"><?= htmlspecialchars($block['caption']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php elseif ($imageStyles[$currentImageStyle] === 'image-full-width'): ?>
                <div class="<?= $imageStyles[$currentImageStyle] ?>">
                    <img src="admin/moduels/QLCTtintuc/uploads/<?= htmlspecialchars($block['image_url']) ?>" 
                         alt="<?= htmlspecialchars($block['caption']) ?>">
                    <?php if (!empty($block['caption'])): ?>
                        <div class="caption"><?= htmlspecialchars($block['caption']) ?></div>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                <div class="image-container">
                    <div class="<?= $imageStyles[$currentImageStyle] ?>">
                        <img src="admin/moduels/QLCTtintuc/uploads/<?= htmlspecialchars($block['image_url']) ?>" 
                             alt="<?= htmlspecialchars($block['caption']) ?>">
                        <?php if (!empty($block['caption'])): ?>
                            <div class="caption"><?= htmlspecialchars($block['caption']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
        <?php endif; ?>
        <?php endwhile; ?>
    </div>

   <!-- Phần bình luận -->
<div class="comments-section">
    <h2>Bình luận</h2>
    
    <?php if (isset($comment_success)): ?>
        <div class="alert alert-success"><?= $comment_success ?></div>
    <?php elseif (isset($comment_error)): ?>
        <div class="alert alert-danger"><?= $comment_error ?></div>
    <?php endif; ?>
    
    <!-- Form bình luận -->
    <form method="POST" action="" class="comment-form">
        <input type="hidden" name="article_id" value="<?= $article_id ?>">
        
        <div class="form-group">
            <label for="user_name">Tên của bạn:</label>
            <input type="text" id="user_name" name="user_name" required class="form-control">
        </div>
        
        <div class="form-group">
            <label for="user_email">Email (không bắt buộc):</label>
            <input type="email" id="user_email" name="user_email" class="form-control">
        </div>
        
        <div class="form-group">
            <label for="content">Nội dung bình luận:</label>
            <textarea id="content" name="content" rows="4" required class="form-control"></textarea>
        </div>
        
        <button type="submit" name="submit_comment" class="btn btn-primary">Gửi bình luận</button>
    </form>
    
   
</div>

<!-- xuly -->
<?php 
$mysqli = new mysqli("db", "root", "123123", "web-explore");
if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}

// Xử lý gửi bình luận
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    $article_id = $mysqli->real_escape_string($_POST['article_id']);
    $user_name = $mysqli->real_escape_string($_POST['user_name']);
    // $user_email = $mysqli->real_escape_string($_POST['user_email']);
    $content = $mysqli->real_escape_string($_POST['content']);
    
    $sql = "INSERT INTO comments (article_id, user_name, content) 
            VALUES ('$article_id', '$user_name',  '$content')";
    
    if ($mysqli->query($sql) === TRUE) {
        $comment_success = "Bình luận của bạn đã được gửi thành công!";
    } else {
        $comment_error = "Có lỗi xảy ra khi gửi bình luận: " . $mysqli->error;
    }
}

if (!isset($_GET['id'])) {
    die("Thiếu tham số ID bài viết");
}

$article_id = $mysqli->real_escape_string($_GET['id']);
?>
 <!-- Danh sách bình luận -->
 <div class="comments-list">
        <?php
        $sql = "SELECT * FROM comments WHERE article_id = '$article_id' ORDER BY created_at DESC";
        $comments = $mysqli->query($sql);
        
        if ($comments->num_rows > 0): 
            while ($comment = $comments->fetch_assoc()): 
        ?>
            <div class="comment">
                <div class="comment-header">
                    <strong><?= htmlspecialchars($comment['user_name']) ?></strong>
                    <span class="comment-date"><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></span>
                    <!-- <a href="quanlychitietbaiviet/xuly.php?id=<?php echo $comment['id']; ?>">Xóa bình luận</a> -->
                <!-- <a href="admin/moduels/quanlychitietbaiviet/xuly.php?id=<?php echo $comment['id']; ?>&article_id=<?php echo $article_id; ?>">Xóa bình luận</a> -->
                <!-- <a href="admin/moduels/quanlychitietbaiviet/xuly.php?id=<?php echo $comment['id']; ?>&article_id=<?php echo $article_id; ?>">Xóa bình luận</a> -->
                <form action="admin/moduels/QLCTtintuc/xuly.php?id=<?php echo $comment['id']; ?>" method="post" style="display: inline;">
    <!-- <input type="hidden" name="id" value="<?php echo $comment['id']; ?>"> -->
    <input type="hidden" name="article_id" value="<?php echo $article_id; ?>">
    <button type="submit" style="background: none; border: none; color: #007bff; cursor: pointer; padding: 0;">
        Xóa bình luận
    </button>
</form>
                    <!-- <a href="xuly.php?id=<?php echo $comment['id']; ?>&article_id=<?php echo $article_id; ?>">Xóa bình luận</a> -->
                    <!-- <a href="chitietbaiviet.php?xuly.php&delete_comment=<?php echo $comment['id']; ?>&article_id=<?php echo $article_id; ?>&id=<?php echo $article_id; ?>">Xóa bình luận</a> -->
                    <!-- <a href="admin/moduels/quanlychitietbaiviet/chitietbaiviet.php?admin/moduels/quanlychitietbaiviet/xuly.php&id=<?php echo $comment['id'];  ?>">Xóa bình luận</a> -->
                </div>
                <div class="comment-content">
                    <?= nl2br(htmlspecialchars($comment['content'])) ?>
                </div>
            </div>
        <?php 
            endwhile;
        else: 
        ?>
            <p>Chưa có bình luận nào. Hãy là người đầu tiên bình luận!</p>
        <?php endif; ?>
    </div>
        <div class="back-link">
    <a href="index.php?page=tintuc">Quay lại trang tin tức</a>
    </div>
</body>
</html>