# 🧪 Science-Explore

**Science-Explore** là một website tin tức khoa học, cung cấp các bài viết về khoa học – lịch sử – nhân vật khoa học, cho phép người dùng đọc tin, tìm kiếm, bình luận và quản trị nội dung.  
Dự án được xây dựng nhằm phục vụ mục đích **học tập, đồ án và thực hành phát triển web với PHP & MySQL**, có hỗ trợ **Docker** để triển khai nhanh.

---

## 🚀 Chức năng chính

### 👤 Người dùng
- Xem danh sách tin tức khoa học
- Xem chi tiết bài viết
- Tìm kiếm bài viết theo từ khóa
- Đăng nhập / đăng ký
- Bình luận bài viết

### 🔐 Quản trị viên (Admin)
- Đăng nhập trang quản trị
- Thêm / sửa / xóa bài viết
- Quản lý danh mục tin tức
- Quản lý người dùng
- Quản lý bình luận

---

## 🛠️ Công nghệ sử dụng

- **Backend:** PHP (thuần)
- **Frontend:** HTML, CSS, JavaScript
- **Database:** MySQL
- **Triển khai:** Docker, Docker Compose
- **Khác:** AJAX, CKEditor (soạn thảo nội dung)

---

## 📁 Cấu trúc thư mục

```

Science-Explore/
│
├── admin/              # Trang quản trị
├── auth_project/       # Xử lý đăng nhập / đăng ký
├── css/                # File CSS
├── js/                 # File JavaScript
├── images/             # Hình ảnh
├── db/                 # File SQL database
├── login/              # Giao diện đăng nhập
├── pages/              # Các trang nội dung
├── page_homes/         # Trang chủ
├── tintuckhoahoc/      # Module tin tức khoa học
├── WebSite/            # Module giao diện phụ
│
├── index.php           # File entry chính
├── Dockerfile
├── docker-compose.yml
├── .gitignore
└── README.md

````

---

## 🐳 Hướng dẫn chạy dự án bằng Docker

### 1️⃣ Clone project
```bash
git clone https://github.com/Devle15/Science-Explore.git
cd Science-Explore
````

### 2️⃣ Chạy Docker

```bash
docker-compose up -d
```

### 3️⃣ Truy cập website

* Website: `http://localhost:8080`
* phpMyAdmin (nếu có): `http://localhost:8081`

---

## 🗄️ Database

* Database được cung cấp sẵn trong thư mục `db/`
* Docker sẽ tự động import database khi khởi động container
* Có sẵn dữ liệu mẫu để test chức năng

---

## 🎯 Mục tiêu dự án

* Rèn luyện kỹ năng PHP & MySQL
* Hiểu mô hình website tin tức
* Thực hành phân quyền người dùng
* Làm quen với Docker trong triển khai web

---

## 👨‍💻 Tác giả

* **Họ tên:** Phúc Hậu
* **GitHub:** [https://github.com/Devle15](https://github.com/Devle15)

---

## 📌 Ghi chú

* Dự án đang tiếp tục được cải thiện
* Có thể mở rộng thêm:

  * Phân trang
  * Like / rating bài viết
  * REST API
  * Giao diện responsive nâng cao
