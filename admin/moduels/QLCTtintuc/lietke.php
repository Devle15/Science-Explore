<?php
$mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}
 
// Lấy danh sách bài viết với thông tin chi tiết
$sql = "SELECT 
            a.idtintuc, 
            MAX(a.title) AS title, 
            MAX(a.hinhanh) AS hinhanh, 
            COUNT(ab.idtintuc) AS block_count 
        FROM tintucc a 
        LEFT JOIN chitiettintuc ab ON a.idtintuc = ab.idtintuc 
        GROUP BY a.idtintuc 
        ORDER BY a.idtintuc DESC";
$articles = $mysqli->query($sql);

// Hiển thị thông báo thành công nếu có
if (isset($_GET['success'])) {
    echo '<div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            Bài viết đã được lưu thành công!
          </div>';
}
?>
 
<!DOCTYPE html>
<html lang="vi"> 
<head>
</head>
    <link rel="stylesheet" href="index.css">
<body>
<h1>Danh sách bài viết</h1>
    <div class="container">
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tiêu đề</th>
                    <th>Số lượng block</th>
                    <th>Hành động</th>
                    <th>Hình ảnh</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($article = $articles->fetch_assoc()): ?>
                <tr>
                    <td><?= $article['idtintuc'] ?></td>
                    <td><?= htmlspecialchars($article['title']) ?></td>
                    <td><?= $article['block_count'] ?></td>
                    <td class="action-links">
                        <a href="QLCTtintuc/chitiet.php?id=<?= $article['idtintuc'] ?>">Xem chi tiết</a>
                        <a href="index.php?action=suaCTtintuc&id=<?= $article['idtintuc'] ?>">Sửa</a>
                        <a href="QLCTtintuc/save_article.php?&id=<?= $article['idtintuc'] ?>" 
                           onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này?')">Xóa</a>
                    </td>
                    <td>
                        <?php if(!empty($article['hinhanh'])): ?>
                            <img src="QLCTtintuc/uploads/<?= $article['hinhanh'] ?>" class="thumbnail">
                        <?php else: ?>
                            Không có hình ảnh
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>



<style>
    /* style.css */
/* Reset và font chung */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}


h1, h2 {
    color: #2c3e50;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

/* Alert messages */
.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 4px;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

/* Responsive */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    th, td {
        padding: 8px 10px;
    }
    
    .block {
        padding: 15px;
    }
}
</style>