<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin Tức Khoa Học</title>
    <!-- <link rel="stylesheet" href="tintuckhoahoc/ST.css"> -->
    <link rel="stylesheet" href="css/style1.css">
</head> 
<body>
<div class="tintuc-page"> <!-- Added wrapper div with specific class -->
<?php
  include("admin/config.php");
?>

<!-- phần chính -->
<div class="c">

<?php 
            // while ($row = mysqli_fetch_array($query_baiviet)) { 
                ?>
        <!-- Left Column -->
        <div class="left">
        <?php
  // Xác định trang hiện tại
$current_page = isset($_GET['trang']) ? (int)$_GET['trang'] : 1;
if ($current_page < 1) $current_page = 1;

// Số bài viết mỗi trang
$per_page = 8;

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


?>
        <?php 
            while ($row = mysqli_fetch_array($query_baiviet)) { 
                ?>
                
            <div class="item">
                <a href="index.php?page=tintuc&id=<?php echo $row['idtintuc']; ?>">
                        <img src="admin/moduels/QLCTtintuc/uploads/<?php echo $row['hinhanh']; ?>" alt="<?php echo $row['title']; ?>" class="ima">
                </a>
                <a href="index.php?page=tintuc&id=<?php echo $row['idtintuc']; ?>" class="news-title"><?php echo $row['mota']; ?></a>
            </div>         
            <?php } ?>
        </div>
        
        
        <!-- Center Column -->
        <div class="center">
        <?php
  // Xác định trang hiện tại
$current_page = isset($_GET['trang']) ? (int)$_GET['trang'] : 1;
if ($current_page < 1) $current_page = 1;

// Số bài viết mỗi trang
$per_page = 1;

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
// $sql_baiviet = "SELECT * FROM tintucc,chitiettintuc ORDER BY idtintuc DESC LIMIT $offset, $per_page";
// $query_baiviet = mysqli_query($mysqli, $sql_baiviet);

$sql = "SELECT t.*, c.* 
        FROM tintucc t
        JOIN chitiettintuc c ON t.idtintuc = c.idtintuc
        ORDER BY t.idtintuc DESC 
        LIMIT $offset, $per_page";
$query = mysqli_query($mysqli, $sql);


// $sql_tt = "SELECT * FROM chitiettintuc ORDER BY idtintuc DESC LIMIT $offset, $per_page";
// $query_tt = mysqli_query($mysqli, $sql_tt);

?>
<?php 
            while ($row = mysqli_fetch_array($query) ){ 
            // $rows = mysqli_fetch_array($query_tt) ) { 
                ?>
            <div class="feature">
            <a href="index.php?page=tintuc&id=<?php echo $row['idtintuc']; ?>">
            <img src="admin/moduels/QLCTtintuc/uploads/<?php echo $row['hinhanh']; ?>" alt="<?php echo $row['title']; ?>" class="feature-ima">
                </a>      
                
                <!-- <a href="index.php?page=tintuc&id=<?php echo $row['idtintuc']; ?>">
                        <img src="admin/moduels/QLCTtintuc/uploads/<?php echo $row['hinhanh']; ?>" alt="<?php echo $row['title']; ?>" class="ima">
                </a> -->
                <!-- <h2 class="feature-title"><?php echo $row['idtintuc']; ?></h2> -->
            
                <ul class="bullet-list">
                    <li><?php echo $row['title']; ?></li>
                    <li><?php echo $row['mota']; ?></li>
                    <!-- <li>Ông Trump lên tiếng về thỏa thuận khoáng sản Mỹ - Ukraine</li>
                    <li>Loạt công trình giao thông thay đổi diện mạo TPHCM</li> -->
                </ul>
                
                <div class="image-row">
                <img src="images/trai dat.jpg" alt="TPHCM sáp nhập">
                <img src="images/vu tru.jpg" alt="Đột phá từ nội lực">
                    <!-- <img src="admin/moduels/QLCTtintuc/uploads/<?php echo $row['image_url']; ?>" alt="TPHCM sáp nhập">
                    <img src="admin/moduels/QLCTtintuc/uploads/<?php echo $row['image_url']; ?>" alt="Đột phá từ nội lực"> -->
                </div>
                
                <div class="item">
                    <a href="#" class="news-title"><?php echo $row['caption']; ?></a>
                </div>
                
                <div class="item">
                    <a href="#" class="news-title"><?php echo $row['content']; ?></a>
                </div>
                <div class="item">
                    <a  style="color: red;" href="#" class="news-title">Tin mới cập nhật</a>
                </div>
                <div class="item">
                <img src="images/nusinh.jpg" alt="Công an Vĩnh Long" class="ima">
                <a href="#" class="news-title">Công an Vĩnh Long nêu khuyến cáo liên quan vụ nữ sinh tử vong</a>
            </div>
            <div class="item">
                    <a style="color: gray; text-align:center;" href="#" class="news-title">Luôn cập nhật những tin tức mới nhất và đáng tin cậy</a>
                </div>
            </div>
            <?php } ?>
        </div>
        
        <!-- Right Column -->
        <div class="right">

            
            <h3 class="column-title">CẬP NHẬT XU HƯỚNG</h3>
            <?php 
            $sql_baiviet = "SELECT * FROM tintucc ORDER BY idtintuc ASC LIMIT 4";
            $query_baiviet = mysqli_query($mysqli, $sql_baiviet);
            while ($row = mysqli_fetch_array($query_baiviet)) { 
                ?>
            <!-- <div class="item">
                <img src="images/hien tuong.jpg" alt="Giám đốc sở" class="ima">
                <a href="#" class="news-title">Giám đốc sở, tỉnh ủy viên có thể về làm bí thư, chủ tịch xã sau sáp nhập</a>
            </div> -->
            <div class="item">
                <img src="admin/moduels/QLCTtintuc/uploads/<?php echo $row['hinhanh']; ?>" alt="<?php echo $row['title']; ?>" class="ima">
                <a href="#" class="news-title"><?php echo $row['mota']; ?></a>
            </div>
            <?php 
            }
            ?>
            
            <!-- <div class="item">
                <img src="images/hien tuong.jpg" alt="Công chức cấp xã" class="ima">
                <a href="#" class="news-title">Gần 37% công chức cấp xã qua thi tuyển, còn lại từ các nguồn khác</a>
            </div>
            
            <div class="item">
                <img src="images/hien tuong.jpg" alt="Sáp nhập An Giang" class="ima">
                <a href="#" class="news-title">Người dân nói gì khi sáp nhập An Giang và Kiên Giang?</a>
            </div> -->
            
            <div class="comment-box">
                <input type="text" class="comment-input" placeholder="Chia sẻ ý kiến của bạn...">
                <div class="send-icon">➤</div>
            </div>
            
            <div class="footer-line"></div>
            
            <div class="footer-event">
                <h4 class="event-title">ĐẠI LỄ VESAK NĂM 2025</h4>
                <p class="event-description">Các tổ chức tôn giáo được tạo điều kiện tham gia hoạt động quốc tế</p>
            </div>

            <div class="item">
                <img src="images/hien tuong.jpg" alt="Công chức cấp xã" class="ima">
                <a href="#" class="news-title">Gần 37% công chức cấp xã qua thi tuyển, còn lại từ các nguồn khác</a>
            </div>
        </div>
    </div>

    
    <!-- <div class="news-item featured-news">
        <div class="image-container">
            <img src="tintuckhoahoc/hinh/tintucheader.jpg" alt="Featured News Image">
        </div>
        <div class="text-container">
            <h3>1/4/2025</h3>
            <a href="index.php?page=tintuc&id=0"><p>NASA đã vô tình phá hủy bằng chứng về sự sống trên sao Hỏa</p></a>
            <a href="index.php?page=tintuc&id=0">Đọc bài viết →</a>
        </div>
    </div> -->

    <!-- <main class="news-list">
        <div class="containe">
            <?php 
            while ($row = mysqli_fetch_array($query_baiviet)) { 
                ?>
                <div class="news-item">
                    <a href="index.php?page=tintuc&id=<?php echo $row['idtintuc']; ?>">
                        <img src="admin/moduels/QLCTtintuc/uploads/<?php echo $row['hinhanh']; ?>" alt="<?php echo $row['title']; ?>">
                    </a>
                    <div class="text-container">
                        <h3>14/2/2025</h3>
                        <a href="index.php?page=tintuc&id=<?php echo $row['idtintuc']; ?>">
                            <p><strong><?php echo $row['caption']; ?></strong></p>
                        </a>
                        <a href="index.php?page=tintuc&id=<?php echo $row['idtintuc']; ?>">Đọc bài viết →</a>
                    </div>
                </div> 
            <?php } ?>
        </div>
    </main> -->

<!-- Đặt phần phân trang này ở cuối phần nội dung chính, trước phần "phần hai" -->
 </style>
<div style="clear:both"></div>
<div class="pagination-container">
    <ul class="pagination">
        <?php if ($current_page > 1): ?>
            <li>
                <a href="?page=tintuc&trang=1" title="Trang đầu">
                    &laquo;&laquo;
                </a>
            </li>
            <li>
                <a href="?page=tintuc&trang=<?php echo $current_page - 1; ?>" title="Trang trước">
                    &laquo;
                </a>
            </li>
        <?php endif; ?>

        <?php 
        // Hiển thị tối đa 5 trang xung quanh trang hiện tại
        $start = max(1, $current_page - 2);
        $end = min($total_pages, $current_page + 2);
        
        if ($start > 1) {
            echo '<li><a href="?page=tintuc&trang=1">1</a></li>';
            if ($start > 2) {
                echo '<li><span class="dots">...</span></li>';
            }
        }
        
        for ($i = $start; $i <= $end; $i++): ?>
            <li <?php echo ($i == $current_page) ? 'class="active"' : ''; ?>>
                <a href="?page=tintuc&trang=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; 
        
        if ($end < $total_pages) {
            if ($end < $total_pages - 1) {
                echo '<li><span class="dots">...</span></li>';
            }
            echo '<li><a href="?page=tintuc&trang='.$total_pages.'">'.$total_pages.'</a></li>';
        }
        ?>

        <?php if ($current_page < $total_pages): ?>
            <li>
                <a href="?page=tintuc&trang=<?php echo $current_page + 1; ?>" title="Trang sau">
                    &raquo;
                </a>
            </li>
            <li>
                <a href="?page=tintuc&trang=<?php echo $total_pages; ?>" title="Trang cuối">
                    &raquo;&raquo;
                </a>
            </li>
        <?php endif; ?>
    </ul>
    
    <div class="page-info">
        Trang <?php echo $current_page; ?> / <?php echo $total_pages; ?>
    </div>
</div>
<!-- phần hai -->

<div class="news-container">
        <!-- Tin 1 -->
        <div class="items">
            <div class="NS-image-container">
                <img src="tintuckhoahoc/hinh/tintuc1.1.jpg" alt="Công an Vĩnh Long" class="NS-image">
            </div>
            <div class="news-content">
                <!-- <a href="tintuckhoahoc/tintuc/tintuc1.php" class="NStitle">Ngôi chùa cổ 700 tuổi trên sông Dương Tử, vẫn vững chắc qua bao đợt thiên tai</a> -->
                <a href="index.php?page=tintuc&ed=1000" class="NStitle">Ngôi chùa cổ 700 tuổi trên sông Dương Tử, vẫn vững chắc qua bao đợt thiên tai</a>
            </div>
        </div>
        
        <!-- Tin 2 -->
        <div class="items">
            <div class="NS-image-container">
                <img src="tintuckhoahoc/hinh/tintuc2.1.jpg" alt="Bản đồ Việt Nam" class="NS-image">
                <div class="camera-icon">🔍</div>
            </div>
            <div class="news-content">
                <a href="index.php?page=tintuc&ed=2000" class="NStitle">Những điều chưa biết về khủng long</a>
            </div>
        </div>
        
        <!-- Tin 3 -->
        <div class="items">
            <div class="NS-image-container">
                <img src="tintuckhoahoc/hinh/tintuc4.3.jpg" alt="Thành nhầu" class="NS-image">
            </div>
            <div class="news-content">
                <a href="tintuckhoahoc/tintuc/tintuc3.php" class="NStitle">Tìm hiểu về hiện tượng Nhật thực và Nguyệt thực</a>
            </div>
        </div>
        
        <!-- Tin 4 -->
        <div class="items">
            <div class="NS-image-container">
                <img src="tintuckhoahoc/hinh/tintuc5.1.jpg" alt="BTV Thụy Hằng" class="NS-image">
            </div>
            <div class="news-content">
                <a href="tintuckhoahoc/tintuc/tintuc4.php" class="NStitle">Tổ tiên loài người đã khám phá ra lửa khi nào?</a>
                <div class="comment-count">
                    <span class="comment-icon">💬</span>
                    1
                </div>
            </div>
        </div>
        
        <!-- Tin 5 -->
        <div class="items">
            <div class="NS-image-container">
                <img src="tintuckhoahoc/hinh/tintuc6.jpg" alt="Bản đồ sáp nhập" class="NS-image">
            </div>
            <div class="news-content">
                <a href="tintuckhoahoc/tintuc/tintuc5.php" class="NStitle">Vệ tinh của Nga có thể chụp ảnh Trái đất với độ phân giải lên tới nửa mét</a>
                <div class="comment-count">
                    <span class="comment-icon">💬</span>
                    7
                </div>
            </div>
        </div>
    </div>
    
    <div class="category-bar">
        <a href="#" class="category">Thời sự</a>
        <a href="#" class="category">Du lịch</a>
        <a href="#" class="category">Sức khỏe</a>
        <a href="#" class="category">Văn hóa - Giải trí</a>
        <a href="#" class="category active">Tuần Việt Nam</a>
        <div class="more-icon">☰</div>
    </div>
    <!-- phần hai -->
</body>
</html>