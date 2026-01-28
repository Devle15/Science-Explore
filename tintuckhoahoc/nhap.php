<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin Tức Khoa Học</title>
    <link rel="stylesheet" href="tintuckhoahoc/ST.css">
    <link rel="stylesheet" href="css/style.css">
</head> 
<body> 
<?php
  include("admin/config.php");
  // Xác định trang hiện tại
$current_page = isset($_GET['trang']) ? (int)$_GET['trang'] : 1;
if ($current_page < 1) $current_page = 1;

// Số bài viết mỗi trang
$per_page = 4;

// Tính offset
$offset = ($current_page - 1) * $per_page;

// Lấy tổng số bài viết
$sql_count = "SELECT COUNT(*) as total FROM tintucc";
$result_count = mysqli_query($mysqli, $sql_count);
$row_count = mysqli_fetch_assoc($result_count);
$total_items = $row_count['total'];

// Tính tổng số trang
$total_pages = ceil($total_items / $per_page);

// Đảm bảo current_page không vượt quá total_pages
if ($current_page > $total_pages && $total_pages > 0) {
    $current_page = $total_pages;
}

// Lấy bài viết cho trang hiện tại
$sql_baiviet = "SELECT * FROM tintucc ORDER BY idtintuc DESC LIMIT $offset, $per_page";
$query_baiviet = mysqli_query($mysqli, $sql_baiviet);

//   $sql_tintuc = "SELECT * FROM articles,article_blocks ORDER BY id DESC";
//   $sql_tintuc = "SELECT * FROM tintucc ";
//   $query_tintuc = mysqli_query($mysqli, $sql_tintuc);
  
?>

    <div class="news-item featured-news">
        <div class="image-container">
            <img src="tintuckhoahoc/hinh/tintucheader.jpg" alt="Featured News Image">
        </div>
        <div class="text-container">
            <h3>1/4/2025</h3>
            <a href="index.php?page=tintuc&id=0"><p>NASA đã vô tình phá hủy bằng chứng về sự sống trên sao Hỏa</p></a>
            <a href="index.php?page=tintuc&id=0">Đọc bài viết →</a>
        </div>
    </div>

    <main class="news-list">
        <div class="containe">
            <!-- Danh sách tin tức từ database -->
            <?php 
            while ($row = mysqli_fetch_array($query_baiviet)) { 
            // while ($row = mysqli_fetch_array($query_tintuc)) { 
                ?>
                <div class="news-item">
                    <a href="index.php?page=tintuc&id=<?php echo $row['idtintuc']; ?>">
                        <img src="admin/moduels/QLCTtintuc/uploads/<?php echo $row['hinhanh']; ?>" alt="<?php echo $row['title']; ?>">
                    </a>
                    <div class="text-container">
                        <h3>14/2/2025</h3>
                        <a href="index.php?page=tintuc&id=<?php echo $row['idtintuc']; ?>">
                            <!-- <p><strong><?php echo $row['caption']; ?></strong></p> -->
                        </a>
                        <a href="index.php?page=tintuc&id=<?php echo $row['idtintuc']; ?>">Đọc bài viết →</a>
                    </div>
                </div> 
            <?php } ?>
            
            <!-- Danh sách tin tức cố định -->
            <!-- <div class="news-item">
                <a href="index.php?page=tintuc&id=10000"><img src="tintuckhoahoc/hinh/tintuc1.2.jpg" alt="News Image 1"></a>
                <div class="text-container">
                    <h3>14/2/2025</h3>
                    <a href="index.php?page=tintuc&id=10000"><p><strong>Ngôi chùa cổ 700 tuổi trên sông Dương Tử, vẫn vững chắc qua bao đợt thiên tai</strong></p></a>
                    <a href="index.php?page=tintuc&id=10000">Đọc bài viết →</a>
                </div>
            </div>

            <div class="news-item">
                <a href="index.php?page=tintuc&id=20000"><img src="tintuckhoahoc/hinh/tintuc2.1.jpg" alt="News Image 2"></a>
                <h3>2/3/2025</h3>
                <a href="index.php?page=tintuc&id=20000"><p><strong>Những điều chưa biết về khủng long</strong></p></a>
                <a href="index.php?page=tintuc&id=20000">Đọc bài viết →</a>
            </div> -->

            <!-- Và tiếp tục cho các tin khác, thay đổi tương tự -->
            <!-- <div class="news-item">
                <a href="index.php?page=tintuc&id=30000"><img src="tintuckhoahoc/hinh/hình.jpg" alt="News Image 3"></a>
                <h3>1/1/2025</h3>
                <a href="index.php?page=tintuc&id=30000"><p><strong>NASA/ESA chụp được "cánh cổng mở vào vũ trụ khác"</strong></p></a>
                <a href="index.php?page=tintuc&id=30000">Đọc bài viết →</a>
            </div> -->

            <!-- Tương tự cho các tin tức còn lại -->
            <!-- <div class="news-item">
                <a href="index.php?page=tintuc&id=40000"><img src="tintuckhoahoc/hinh/tintuc4.3.jpg" height="180" width="315" alt=""></a>
                <h3>28/8/2024</h3>
                <a href="index.php?page=tintuc&id=40000"><p><strong>Tìm hiểu về hiện tượng Nhật thực và Nguyệt thực</strong></p></a>
                <a href="index.php?page=tintuc&id=40000">Đọc bài viết →</a>
            </div> -->

            <!-- <div class="news-item">
                <a href="index.php?page=tintuc&id=5"><img src="tintuckhoahoc/hinh/tintuc5.1.jpg" height="180" width="315" alt=""></a>
                <h3>28/8/2024</h3>
                <a href="index.php?page=tintuc&id=50000"><p><strong>Tổ tiên loài người đã khám phá ra lửa khi nào?</strong></p></a>
                <a href="index.php?page=tintuc&id=5000">Đọc bài viết →</a>
            </div> -->

            <!-- Tiếp tục cho đến hết các tin tức -->
        </div>
    </main>

<!-- Phân trang -->
<div style="clear:both"></div>
<ul class="pagination">
    <?php if ($current_page > 1): ?>
        <li><a href="?page=tintuc&trang=<?php echo $current_page - 1; ?>">&laquo; Trước</a></li>
    <?php endif; ?>

    <?php 
    // Hiển thị tối đa 5 trang xung quanh trang hiện tại
    $start = max(1, $current_page - 2);
    $end = min($total_pages, $current_page + 2);
    
    if ($start > 1) {
        echo '<li><a href="?page=tintuc&trang=1">1</a></li>';
        if ($start > 2) {
            echo '<li><span>...</span></li>';
        }
    }
    
    for ($i = $start; $i <= $end; $i++): ?>
        <li <?php echo ($i == $current_page) ? 'class="active"' : ''; ?>>
            <a href="?page=tintuc&trang=<?php echo $i; ?>"><?php echo $i; ?></a>
        </li>
    <?php endfor; 
    
    if ($end < $total_pages) {
        if ($end < $total_pages - 1) {
            echo '<li><span>...</span></li>';
        }
        echo '<li><a href="?page=tintuc&trang='.$total_pages.'">'.$total_pages.'</a></li>';
    }
    ?>

    <?php if ($current_page < $total_pages): ?>
        <li><a href="?page=tintuc&trang=<?php echo $current_page + 1; ?>">Sau &raquo;</a></li>
    <?php endif; ?>
</ul>
<style>
        .pagination {
            display: flex;
            justify-content: center;
            margin: 20px 0;
            list-style: none;
            padding: 0;
        }
        .pagination li {
            margin: 0 5px;
        }
        .pagination a {
            display: inline-block;
            padding: 5px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #333;
        }
        .pagination a:hover {
            background-color: #eee;
        }
        .pagination .active a {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
    </style>
</body>
</html>     