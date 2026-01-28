 <!-- Footer Section -->
 <footer class="footer">
 <button id="backToTopBtn">
 <i class="fa-solid fa-jet-fighter-up"></i>
</button>

<script>
// Khi người dùng cuộn xuống 100px từ đỉnh trang, hiển thị nút
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
  if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
    document.getElementById("backToTopBtn").style.display = "block";
  } else {
    document.getElementById("backToTopBtn").style.display = "none";
  }
}

// Khi người dùng click vào nút, cuộn lên đầu trang
document.getElementById("backToTopBtn").addEventListener("click", function() {
  window.scrollTo({
    top: 0,
    behavior: "smooth"
  });
});
</script>
    <div class="container">
        <div class="menu-footer">
            <ul>
                <li><a href="#">Trang chủ</a></li>
                <li><a href="#">Chính sách bảo mật</a></li>
                <li><a href="#">Liên hệ</a></li>
                <li><a href="#"><i class="fab fa-facebook"></i> Facebook</a></li>
            </ul>
        </div>
        <div class="copyright">
            <p>&copy; 2025 My Web. Tất cả quyền được bảo lưu.</p>
        </div>
    </div>
 
</footer>