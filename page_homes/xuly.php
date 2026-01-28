<?php
$mysqli = new mysqli("db", "root", "123123", "web-explore");

if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}

// Lấy thể loại từ URL
$theloai = isset($_GET['theloai']) ? $mysqli->real_escape_string($_GET['theloai']) : '';

if (empty($theloai)) {
    die("Thiếu tham số thể loại");
}

// Thiết lập phân trang
$current_page = isset($_GET['trang']) ? (int)$_GET['trang'] : 1;
if ($current_page < 1) $current_page = 1;
$per_page = 6;
$offset = ($current_page - 1) * $per_page;

// Đếm tổng số bài viết của thể loại
$sql_count = "SELECT COUNT(*) as total FROM danhmucc WHERE theloai = '$theloai'";
$result_count = $mysqli->query($sql_count);
$row_count = $result_count->fetch_assoc();
$total_items = $row_count['total'];
$total_pages = ceil($total_items / $per_page);

// Đảm bảo trang hiện tại không vượt quá tổng số trang
if ($current_page > $total_pages && $total_pages > 0) {
    header("Location: ?page=chuyende&theloai=".$theloai."&trang=".$total_pages);
    exit();
}

// Lấy danh sách bài viết
$sql_baiviet = "SELECT * FROM danhmucc 
                WHERE theloai = '$theloai'
                ORDER BY iddanhmuc DESC 
                LIMIT $offset, $per_page";
$result_baiviet = $mysqli->query($sql_baiviet);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài viết <?php echo ucfirst($theloai); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        /* CSS chung */
        
        
        .main-content {
            max-width: 1500px;
            /* margin: 0 auto; */
            /* padding: 20px; */
        }
        
        /* CSS phân trang theo yêu cầu */
        .pagination-container {
            /* margin: 40px 0; */
            text-align: center;
        }
        
        .pagination-info {
    margin-left: -137px;
    margin-bottom: 15px;
    color: #666;
    font-size: 0.9rem;
}
        
        .pagination {
            display: inline-flex;
            list-style: none;
            padding: 0;
            margin: 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            overflow: hidden;
            background: #fff;
        }
        
        .pagination li {
            margin: 0;
            border-right: 1px solid #ddd;
        }
        
        .pagination li:last-child {
            border-right: none;
        }
        
        .pagination a, .pagination span {
            display: inline-block;
            padding: 8px 12px;
            text-decoration: none;
            color: #333;
            transition: all 0.2s;
        }
        
        .pagination a:hover {
            background-color: #f5f5f5;
        }
        
        .pagination .active {
            background-color: #2c3e50;
            color: white;
        }
        
        .pagination .disabled {
            color: #aaa;
            pointer-events: none;
        }
        
        .pagination .dots {
            padding: 8px 6px;
        }
        
        /* Các phần CSS khác giữ nguyên */
        .category-title {
            margin-left: -294px;
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
            font-size: 2.2rem;
            position: relative;
            padding-bottom: 15px;
        }
        
        .category-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: #4a6bff;
        }
        
        .article-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .article-card {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        
        .article-image {
            position: relative;
            height: 200px;
            overflow: hidden;
        }
        
        .article-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .article-card:hover .article-image img {
            transform: scale(1.05);
        }
        
        .article-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 20px;
            color: white;
        }
        
        .article-overlay h3 {
            margin: 0;
            font-size: 1.2rem;
        }
        
        .article-summary {
            padding: 15px;
            color: #555;
            font-size: 0.95rem;
        }
        
        .read-more {
            padding: 0 15px 15px;
        }
        
        .read-more a {
            display: inline-flex;
            align-items: center;
            color: #4a6bff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .read-more a:hover {
            color: #3a5bef;
        }
        
        .read-more i {
            margin-left: 8px;
            transition: transform 0.3s ease;
        }
        
        .read-more a:hover i {
            transform: translateX(3px);
        }
        
        .no-articles {
            margin-left: -294px;
            text-align: center;
            padding: 50px;
            color: #666;
        }
        
        .no-articles i {
            font-size: 3rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .article-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
            }
            
            .category-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

<div class="main-content">
    <div class="inner-wrap">
        <main class="content">
            <h1 class="category-title">Bài viết về <?php echo ucfirst($theloai); ?></h1>
            
            <?php if ($result_baiviet->num_rows > 0): ?>
                <div class="article-grid">
                    <?php while ($row = $result_baiviet->fetch_assoc()): ?>
                        <article class="article-card">
                            <div class="article-image">
                                <a href="index.php?page=chuyende&id=<?php echo $row['iddanhmuc']; ?>">
                                    <img src="admin/moduels/quanlychitietbaiviet/uploads/<?php echo $row['hinhanh']; ?>" alt="<?php echo $row['title']; ?>">
                                </a>
                                <div class="article-overlay">
                                    <h3><?php echo $row['title']; ?></h3>
                                </div>
                            </div>
                            <div class="article-summary">
                                <?php echo mb_substr(strip_tags($row['mota']), 0, 100) . '...'; ?>
                            </div>
                            <div class="read-more">
                                <a href="index.php?page=chuyende&id=<?php echo $row['iddanhmuc']; ?>">
                                    <span>Đọc bài viết</span>
                                    <i class="fa-solid fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                
                <!-- Phân trang theo yêu cầu (1 2 3 ... 11 » »») -->
                <div class="pagination-container">
                    <div class="pagination-info">
                        Trang <?php echo $current_page; ?> / <?php echo $total_pages; ?> 
                        - Tổng <?php echo $total_items; ?> bài viết
                    </div>
                    
                    <?php if ($total_pages > 1): ?>
                    <ul class="pagination">
                        <!-- Hiển thị các trang gần trang hiện tại -->
                        <?php 
                        $start = max(1, $current_page - 1);
                        $end = min($total_pages, $current_page + 1);
                        
                        // Luôn hiển thị trang đầu
                        if ($start > 1): ?>
                            <li>
                                <a href="?page=chuyende&theloai=<?php echo $theloai; ?>&trang=1" <?php echo ($current_page == 1) ? 'class="active"' : ''; ?>>1</a>
                            </li>
                            <?php if ($start > 2): ?>
                                <li><span class="dots">...</span></li>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php for ($i = $start; $i <= $end; $i++): ?>
                            <li>
                                <a href="?page=chuyende&theloai=<?php echo $theloai; ?>&trang=<?php echo $i; ?>" <?php echo ($i == $current_page) ? 'class="active"' : ''; ?>>
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($end < $total_pages): ?>
                            <?php if ($end < $total_pages - 1): ?>
                                <li><span class="dots">...</span></li>
                            <?php endif; ?>
                            <li>
                                <a href="?page=chuyende&theloai=<?php echo $theloai; ?>&trang=<?php echo $total_pages; ?>" <?php echo ($current_page == $total_pages) ? 'class="active"' : ''; ?>>
                                    <?php echo $total_pages; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <!-- Nút trang sau (») -->
                        <?php if ($current_page < $total_pages): ?>
                            <li>
                                <a href="?page=chuyende&theloai=<?php echo $theloai; ?>&trang=<?php echo $current_page + 1; ?>" title="Trang sau">
                                    &raquo;
                                </a>
                            </li>
                        <?php else: ?>
                            <li><span class="disabled">&raquo;</span></li>
                        <?php endif; ?>
                        
                        <!-- Nút cuối trang (»») -->
                        <?php if ($current_page < $total_pages): ?>
                            <li>
                                <a href="?page=chuyende&theloai=<?php echo $theloai; ?>&trang=<?php echo $total_pages; ?>" title="Trang cuối">
                                    &raquo;&raquo;
                                </a>
                            </li>
                        <?php else: ?>
                            <li><span class="disabled">&raquo;&raquo;</span></li>
                        <?php endif; ?>
                    </ul>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="no-articles">
                    <i class="fas fa-newspaper"></i>
                    <p>Hiện chưa có bài viết nào trong danh mục này.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

</body>
</html>