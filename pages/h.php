<?php
include('admin/config.php');
?>
<!-- <link rel="stylesheet" href="../css/style.css"> -->
<header class="header">
    <div class="header-container">
        <div class="inner-wrap">
            <!-- -----logo----- -->
            <div class="logo">
                <img src="images/ai.jpg" alt="Logo">
                <div class="text">
                    <h5>My</h5><span>web</span>
                </div>
            </div>
            <!-- -------------- -->

            <!-- -----menu----- -->
            <nav class="menu">
                <ul> 
                    <li><a style="color:white;" href="index.php?page=home">Trang chủ</a></li>
                    <li><a style="color:white;" href="index.php?page=tintuc">Tin tức</a></li>
                    <li><a style="color:white;" href="index.php?page=chuyende">Bài viết</a></li>
                    <li><a style="color:white;" href="index.php?page=thinghiem">Thí nghiệm</a></li>
                    <li><a style="color:white;" href="index.php?page=nhanvat">Nhân vật nổi tiếng</a></li>
                    <li><a style="color:white;" href="index.php?page=game">Trò chơi</a></li>
                </ul>
            </nav>
            <!-- -------------- -->

            <!-- ---tìm kiếm--- -->
            <!-- ---tìm kiếm có AJAX gợi ý--- -->
<div class="search-container" style="position: relative;">
    <form action="index.php" method="get" autocomplete="off">
        <input type="hidden" name="page" value="timkiem">
        <input type="text" class="search-input" id="searchInput" name="tukhoa" placeholder="Tìm kiếm...">
        <button type="submit" name="timkiem" class="search-button" value="1">
            <span class="search-icon"><i class="fas fa-search"></i></span>
        </button>
        <div id="liveResults" class="autocomplete-results"></div>
    </form>
</div>
            <!-- -------------- -->

            <!-- -----đăng nhập----- -->
            <div class="auth-buttons" id="auth-buttons">
                <?php if (isset($_SESSION['username'])): ?>
                    <?php
                    $username = $mysqli->real_escape_string($_SESSION['username']);
                    $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
                    $query = $mysqli->query($sql);
                    $row = ($query && $query->num_rows > 0) ? $query->fetch_assoc() : null;
                    ?>
                    <button class="btn-login" id="btn-login">
                        <span style='display: flex; justify-content: center; align-items: center;'>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" style="width: 30px; height: 30px; margin-right: 8px;">
                                <path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z"/>
                            </svg>
                            <strong><?= htmlspecialchars($row['full_name'] ?? 'Không tìm thấy') ?></strong>
                        </span>
                    </button>
                    <!-- User Modal -->
                    <div id="userModal" class="modal">
                        <div class="modal-content">
                            <span class="close">×</span>
                            <h2>Thông tin người dùng</h2>
                            <?php if ($row): ?>
                                <p><strong>Tên:</strong> <?= htmlspecialchars($row['full_name']) ?></p>
                                <p><strong>Username:</strong> <?= htmlspecialchars($row['username']) ?></p>
                                <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
                                <a href="auth_project/logout.php">Đăng xuất</a>
                            <?php else: ?>
                                <p>Không tìm thấy thông tin người dùng.</p>
                                <a href="auth_project/logout.php">Đăng xuất</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <button class="btn-login" id="btn-login" onclick="window.location.href='auth_project/login_register.php'">
                        <span style='display: flex; justify-content: center; align-items: center; width: 90px; height: 30px;'>                           
                            <strong>Đăng nhập</strong>
                        </span>
                    </button>
                <?php endif; ?>
            </div>

            <script>
            const userBtn = document.getElementById('btn-login');
            const modal = document.getElementById('userModal');
            const closeBtn = document.querySelector('.close');

            if (modal) {
                userBtn.addEventListener('click', () => {
                    modal.style.display = 'block';
                });

                closeBtn.addEventListener('click', () => {
                    modal.style.display = 'none';
                });

                window.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        modal.style.display = 'none';
                    }
                });
            }
            </script>      
        </div>
    </div>
</header>
    <script src="js/search.js"></script>
<body>
    <div class="menu-containe">
        <div class="many">
            <div class="many-items">
                <a href="index.php?page=chuyende&theloai=thegioi" class="many-item">Thế giới</a>
                <a href="index.php?page=chuyende&theloai=vatly" class="many-item">Vật lý</a>
                <a href="index.php?page=chuyende&theloai=congnghe" class="many-item">Khoa học công nghệ</a>
                <a href="index.php?page=chuyende&theloai=hoahoc" class="many-item">Hóa học</a>
                <a href="index.php?page=chuyende&theloai=lichsu" class="many-item">Lịch sử</a>
                <a href="index.php?page=chuyende&theloai=dialy" class="many-item">Địa lý</a>
                <a href="index.php?page=chuyende&theloai=vanhoc" class="many-item">Văn học</a>
                <a href="index.php?page=chuyende&theloai=vutru" class="many-item">Vũ trụ</a>
                <a href="index.php?page=chuyende&theloai=hientuong" class="many-item">Hiện tượng</a>
                <a href="index.php?page=chuyende&theloai=sinhhoc" class="many-item">Sinh học</a>
                <a href="index.php?page=chuyende&theloai=traidat" class="many-item">Trái đất</a>
                <a href="index.php?page=chuyende&theloai=thiennhien" class="many-item">Thiên nhiên</a>
                <a href="index.php?page=chuyende&theloai=doisong" class="many-item">Đời sống</a>
                <a href="index.php?page=chuyende&theloai=khonggian" class="many-item">Không gian</a>
                <a href="index.php?page=chuyende&theloai=diachat" class="many-item">Địa chất</a>
            </div>
        </div>
    </div>
</body>

<?php ob_end_flush(); ?> <!-- ✅ Kết thúc buffering -->

<style>
    .modal {
        top: 280px;
        right: -131px;
        display: none;
        position: fixed;
        transform: translate(-50%, -50%);
        z-index: 1000;
    }

    .modal-content {
        background-color: white;
        padding: 20px;
        border-radius: 5px;
        width: 300px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        position: relative;
    }

    .close {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 20px;
        cursor: pointer;
    }
</style>
