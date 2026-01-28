<?php
ob_start();
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta charset="UTF-8">
    <title>Khám phá Khoa học</title>
    <link rel="stylesheet" href="css/style1.css">
    <link rel="stylesheet" href="css/ok.css">
    <script src="js/imgslider.js"></script>

</head>
<body>
    <div class="haha">
        <!-- header -->

    <?php 
    include("admin/config.php");
    include("pages/h.php"); 
    ?>
<!-- img-slider -->
    

    <!-- section1 -->
<div class="section1">      
     
    <div class="container-s1"> 
    <div class="science-article">
        <div class="article-header">
            <h1 class="article-title"><br> Khám phá khoa học</h1>
        </div>
        
        <div class="divider"></div>
        
        <div class="article-content">
            
            <div class="quote-box">
                Don't eat that cookie! We need it for science.
            </div>
            
          
        </div>
    </div>
        <div class="inner-wrap">
            

    <div class="slideshow-container" style="width: 100%; margin-top: -78px;">
        <div class="slide fade">
            <img src="images/data-science-15395723392561720279272-0-110-596-1171-crop-1539572344849226021944.webp" alt="Slide 3">
            <div class="caption-overlay">
                <h3>Phân tích và trích xuất thông tin hữu ích từ dữ liệu lớn bằng các phương pháp thống kê, lập trình và học máy.</h3>
                <p>Khoa học dữ liệu (Data Science)</p>
                
            </div>
        </div>
        <div class="slide fade">
            <img src="images/tri-tue-nhan-tao-ai-2-3436.jpg" alt="Slide 4">
            <div class="caption-overlay">
                <h3>Nghiên cứu và phát triển các hệ thống có thể thực hiện các nhiệm vụ thông minh như con người, ví dụ: nhận diện hình ảnh, giọng nói, ra quyết định.</h3>
                <p>Trí tuệ nhân tạo (AI).</p>
                
            </div>
        </div>
        <div class="slide fade">
            <img src="https://hoanghamobile.com/tin-tuc/wp-content/uploads/2024/10/tai-anh-phong-canh-dep-thump.jpg" alt="Slide 1">
            <div class="caption-overlay">
                <h3>Rừng Joganar</h3>
                <p>Phong cảnh thiên nhiên với những cánh rừng mới nhú lên ở phía Đông Bắc </p>
            </div>
        </div>
        <div class="slide fade" >
            <img src="images/tong-thong-dau-tien-cua-nuoc-my.jpg" alt="Slide 2">
            <div class="caption-overlay">
                <h3>Theo chỉ đạo của Tổng thống, Vịnh Mỹ được đưa vào cơ sở dữ liệu tên địa danh chính thức của USGS</h3>
                <p>TIn tức từ cục cảnh sát nhân dân Mỹ.</p>
                
            </div>
        </div>
        
        
        <div class="slide fade">
            <img src="images/loi-ich-doanh-nghiep.jpg" alt="Slide 5">
            <div class="caption-overlay">
                <h3>Mua bán hàng hóa và dịch vụ qua Internet, bao gồm cả hệ thống giỏ hàng, thanh toán trực tuyến, và quản lý đơn hàng.</h3>
                <p>Thương mại điện tử (E-commerce).</p>
                
            </div>
        </div>
        
        <!-- Nút điều hướng -->
        <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
        <a class="next" onclick="plusSlides(1)">&#10095;</a>
        
        <!-- Chấm chỉ số slide -->
        <div class="dots-container">
            <span class="dot" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
            <span class="dot" onclick="currentSlide(3)"></span>
            <span class="dot" onclick="currentSlide(4)"></span>
            <span class="dot" onclick="currentSlide(5)"></span>
        </div>
    </div>
    <!-- end imgslider -->
             

        </div>
    </div>
</div>
<!-- end section1 -->


    <!-- section -->
    <div class="main-content">
        <div class="inner-wrap">
            
        <!-- Content -->
        <main class="content">
        <div class="intro-text">
                                Khám phá thế giới khoa học! Đọc những câu chuyện và bài viết để tìm hiểu về 
                                các tin tức mới nhất, chủ đề nóng, các cuộc thám hiểm đang diễn ra, và nhiều hơn nữa.
        </div>
                            
                            <div class="cta-button">
                                <br> <br>
                            </div>
        <?php
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
            switch ($page) {
                case 'tintuc':
                    if (isset($_GET['id'])) {
                        include("admin/moduels/QLCTtintuc/chitiettintuc.php");
                    } 
                    elseif(isset($_GET['ed']) && $_GET['ed'] == 1000) {
                        include("tintuckhoahoc/tintuc/tintuc1.php");
                    }
                    elseif(isset($_GET['ed']) && $_GET['ed'] == 2000) {
                        include("tintuckhoahoc/tintuc/tintuc2.php");
                    }
                    elseif(isset($_GET['ed']) && $_GET['ed'] == 3000) {
                        include("tintuckhoahoc/tintuc/tintuc10.php");
                    }
                    elseif(isset($_GET['ed']) && $_GET['ed'] == 4000) {
                        include("tintuckhoahoc/tintuc/tintuc14.php");
                    }
                    else {
                        include("page_homes/tintuc.php");
                    }
                    break;
                // Trong index.php, thêm case xử lý thể loại
                case 'chuyende':
                    if (isset($_GET['theloai'])) {
                        include("page_homes/xuly.php"); 
                    } elseif (isset($_GET['id'])) {
                        include("admin/moduels/quanlychitietbaiviet/chitietbaiviet.php");
                    } else {
                        include("page_homes/chuyende.php");
                    }
                    break;
                case 'nhanvat':
                    // if (isset($_GET['id'])) {
                        include("nhanvatlichsu/nvls.php");
                    // } 
                    break;
                case 'game':
                        // if (isset($_GET['id'])) {
                            include("lamgame/siugame.php");
                        // }
                        break;
                case 'thinghiem':
                    // if (isset($_GET['id'])) {
                        include("Website/thinghiem/tc.php");
                    // } 
                    break;
                case 'timkiem':
                        if (isset($_GET['tukhoa'])) {
                            include("page_homes/timkiem.php");
                            // include("page_homes/timkiema.php");
                            
                        } else {
                            echo "<div class='intro-text'>Vui lòng nhập từ khóa tìm kiếm.</div>";
                        }
                        break;
                case 'ajax_search':                      // ✅ THÊM VÀO
                            include("page_homes/ajax_search.php");
                            exit(); // Đảm bảo chỉ trả về JSON, không thêm giao diện
                            break;
                            
                
                default:
                    include("page_homes/home.php");
                    break;
            }
        } else {
            include("page_homes/home.php");
        }
            ?>
                </main>
                <?php 
                ?>
            </div>
        </div>

    <!-- end section -->
     <!-- footer  -->
    <?php include("pages/footer.php"); ?>
    </div>

</body>
</html>
