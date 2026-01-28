<div class="right-wrap">

            <div class="header">
                <h1 style="font-size: 55px; margin-left:73px;">Dashboard! Xin chào admin!</h1>
            </div>
    
            <div class="stats-container">
                <div class="stat-card">
                    <h3>Số tài khoản đã tạo</h3>
                    <div class="stat-value">58</div>
                </div>
                
                <div class="stat-card">
                    <h3>Số bài viết đã thêm</h3>
                    <div class="stat-value">111</div>
                </div>
            </div>
    
            <div class="charts-container">
                <div class="chart-card">
                    <div class="chart-header">
                        <h2>Lượt truy cập theo thời gian trong tuần</h2>
                    </div>
                    <div class="chart">
                        <svg class="line-chart" viewBox="0 0 800 300">
                            <defs>
                                <linearGradient id="gradient" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#3cc8ff" stop-opacity="0.8"/>
                                <stop offset="100%" stop-color="#3cc8ff" stop-opacity="0.1"/>
                                </linearGradient>
                            </defs>
                    
                            <!-- Grid lines -->
                            <line class="chart-axis" x1="50" y1="250" x2="750" y2="250"></line>
                            <line class="chart-axis" x1="50" y1="200" x2="750" y2="200"></line>
                            <line class="chart-axis" x1="50" y1="150" x2="750" y2="150"></line>
                            <line class="chart-axis" x1="50" y1="100" x2="750" y2="100"></line>
                            <line class="chart-axis" x1="50" y1="50" x2="750" y2="50"></line>
                            
                            <!-- Y-axis labels -->
                            <text class="chart-label" x="35" y="250" text-anchor="end">0</text>
                            <text class="chart-label" x="35" y="200" text-anchor="end">500</text>
                            <text class="chart-label" x="35" y="150" text-anchor="end">1000</text>
                            <text class="chart-label" x="35" y="100" text-anchor="end">1500</text>
                            <text class="chart-label" x="35" y="50" text-anchor="end">2000</text>
                            
                            <!-- X-axis labels (days) -->
                            <text class="chart-label" x="75" y="270" text-anchor="middle">T2</text>
                            <text class="chart-label" x="186" y="270" text-anchor="middle">T3</text>
                            <text class="chart-label" x="297" y="270" text-anchor="middle">T4</text>
                            <text class="chart-label" x="408" y="270" text-anchor="middle">T5</text>
                            <text class="chart-label" x="519" y="270" text-anchor="middle">T6</text>
                            <text class="chart-label" x="630" y="270" text-anchor="middle">T7</text>
                            <text class="chart-label" x="741" y="270" text-anchor="middle">CN</text>
                            
                            <!-- Chart line and area -->
                            <path class="chart-area" d="M75,180 L186,120 L297,200 L408,80 L519,150 L630,100 L741,170 L741,250 L75,250 Z"></path>
                            <path class="chart-line" d="M75,180 L186,120 L297,200 L408,80 L519,150 L630,100 L741,170"></path>
                            
                            <!-- Data points -->
                            <circle class="chart-point" cx="75" cy="180" r="6"></circle>
                            <circle class="chart-point" cx="186" cy="120" r="6"></circle>
                            <circle class="chart-point" cx="297" cy="200" r="6"></circle>
                            <circle class="chart-point" cx="408" cy="80" r="6"></circle>
                            <circle class="chart-point" cx="519" cy="150" r="6"></circle>
                            <circle class="chart-point" cx="630" cy="100" r="6"></circle>
                            <circle class="chart-point" cx="741" cy="170" r="6"></circle>
                        </svg>
                    </div>
                </div>
                
            </div>
        </div>


<!-- -----đăng nhập----- -->
<div class="auth-buttons" id="auth-buttons">
    <?php if (isset($_SESSION['username'])): ?>
        <?php
        $username = $_SESSION['username'];
        $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
        $query = $mysqli->query($sql);
        $row = mysqli_fetch_array($query);
        ?>
        <button class="btn-login" id="btn-login">
            <span style='display: flex; justify-content: center; align-items: center;'>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" style="width: 150px; height: 30px; margin-right: 8px;">
                    <path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z"/>
                </svg>
                <!-- <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong> -->
                <strong><?= htmlspecialchars($row['full_name']) ?></strong>
            </span>
        </button>
        <!-- User Modal -->
        <div id="userModal" class="modal">
            <div class="modal-content">
                <span class="close">×</span>
                <h2>Thông tin người dùng</h2>
                <p><strong>Tên:</strong> Admin</p>
                <p><strong>Email:</strong> nguyenvana@example.com</p>
                <p><strong>Số điện thoại:</strong> 0784113857</p>
                <a href="auth_project/logout.php">Đăng xuất</a>
            </div>
        </div>
    <?php else: ?>
        <button class="btn-login" id="btn-login" onclick="window.location.href='../../auth_project/login_register.php'">
            <span style='display: flex; justify-content: center; align-items: center; width: 90px; height: 30px;'>                           
                <strong>Đăng nhập</strong>
            </span>
        </button>
    <?php endif; ?>
</div>

<script>
// Lấy các phần tử
const userBtn = document.getElementById('btn-login');
const modal = document.getElementById('userModal');
const closeBtn = document.querySelector('.close');

// Kiểm tra nếu người dùng đã đăng nhập (modal tồn tại)
if (modal) {
    // Khi nhấn nút username, hiển thị modal
    userBtn.addEventListener('click', () => {
        modal.style.display = 'block';
    });

    // Khi nhấn nút đóng, ẩn modal
    closeBtn.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    // Ẩn modal khi nhấn ra ngoài modal
    window.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
}
</script>

<style>
    .modal {
        top: 280px;
        right: -131px;
            display: none;
            position: fixed;
            /* top: 50%;
            left: 50%; */
            transform: translate(-50%, -50%);
            z-index: 1000;
        }

        /* Nội dung modal */
        .modal-content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            width: 300px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        /* Nút đóng */
        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 20px;
            cursor: pointer;
        }
</style>