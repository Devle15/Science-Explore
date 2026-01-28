-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 04, 2025 at 10:42 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web-explore`
--

-- --------------------------------------------------------

--
-- Table structure for table `bangform`
--

CREATE TABLE `bangform` (
  `id` varchar(10) NOT NULL,
  `tieude` varchar(1000) NOT NULL,
  `main` varchar(1000) NOT NULL,
  `anh` varchar(1000) NOT NULL,
  `motathem` varchar(1000) NOT NULL,
  `mota` varchar(1000) NOT NULL,
  `anhneuco` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bangform`
--

INSERT INTO `bangform` (`id`, `tieude`, `main`, `anh`, `motathem`, `mota`, `anhneuco`) VALUES
('1', 'Bài viết mẫu 1', 'Nội dung mẫu 1', 'anhgg.jpg', 'Mô tả thêm mẫu', 'Giới thiệu ngắn', ''),
('2', 'Bài viết mẫu 2', '', 'sdsfdh', 'Thông tin mở rộng', 'Giới thiệu khoa học', '08990780');

-- --------------------------------------------------------

--
-- Table structure for table `chitietdanhmuc`
--

CREATE TABLE `chitietdanhmuc` (
  `iddanhmuc` varchar(55) NOT NULL,
  `article_id` varchar(55) NOT NULL,
  `block_type` varchar(55) NOT NULL,
  `content` varchar(1000) NOT NULL,
  `image_url` varchar(55) NOT NULL,
  `caption` varchar(1000) NOT NULL,
  `sort_order` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chitietdanhmuc`
--

INSERT INTO `chitietdanhmuc` (`iddanhmuc`, `article_id`, `block_type`, `content`, `image_url`, `caption`, `sort_order`) VALUES
('chu_de_khoa_hoc', 'chu_de_khoa_hoc', 'text', 'if you want', '', '', '0'),
('chu_de_khoa_hoc', 'chu_de_khoa_hoc', 'text', 'time to sleep bro', '', '', '1'),
('chu_de_khoa_hoc', 'chu_de_khoa_hoc', 'image', '', '680f9acdccd6f_anhai.jpg', 'Phụ chú', '2'),
('chu_de_khoa_hoc', 'chu_de_khoa_hoc', 'image', '', '680f9acdcdd96_i1.jpg', 'Phụ chú', '3'),
('20', '20', 'text', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', '', '', '0'),
('20', '20', 'image', '', '68139c9546d87_CP.jpg', '', '1'),
('20', '20', 'image', '', '68124b9aca6c4_vu tru.jpg', 'vutru', '2'),
('chu_de_ai', 'chu_de_ai', 'text', 'Nội dung văn bản', '', '', '0'),
('chu_de_ai', 'chu_de_ai', 'image', '', '6812fb8255f6c_anh2.jpg', 'Mô tả hình ảnh', '1'),
('chu_de_khoa_hoc', 'chu_de_khoa_hoc', 'text', 'Lorem Ipsum ...', '', '', '0'),
('chu_de_khoa_hoc', 'chu_de_khoa_hoc', 'image', '', '6812f95915bdb_trai dat.jpg', 'Mô tả ảnh', '1'),
('chu_de_khoa_hoc', 'chu_de_khoa_hoc', 'image', '', '6812f95916c4b_anh2.jpg', 'Chi tiết ảnh', '2'),
('chu_de_khoa_hoc', 'chu_de_khoa_hoc', 'image', '', '6812f95917e38_ai.jpg', 'Phụ chú ảnh', '3');


--
-- Triggers `chitietdanhmuc`
--
DELIMITER $$
CREATE TRIGGER `tr_insert_danhmucc_if_not_exists` AFTER INSERT ON `chitietdanhmuc` FOR EACH ROW BEGIN
    -- Chỉ thêm nếu iddanhmuc chưa tồn tại trong danhmucc
    IF NOT EXISTS (
        SELECT 1 FROM danhmucc WHERE iddanhmuc = NEW.iddanhmuc
    ) THEN
        INSERT INTO danhmucc (iddanhmuc) VALUES (NEW.iddanhmuc);
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `chitiettintuc`
--

CREATE TABLE `chitiettintuc` (
  `idtintuc` varchar(55) NOT NULL,
  `article_id` varchar(55) NOT NULL,
  `block_type` varchar(55) NOT NULL,
  `content` varchar(1000) NOT NULL,
  `image_url` varchar(55) NOT NULL,
  `caption` varchar(1000) NOT NULL,
  `sort_order` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chitiettintuc`
--

INSERT INTO `chitiettintuc` (`idtintuc`, `article_id`, `block_type`, `content`, `image_url`, `caption`, `sort_order`) VALUES
('chu_de_van_hoc', 'chu_de_van_hoc', 'text', 'Giới thiệu một số tác phẩm văn học tiêu biểu.', '', '', '0'),
('chu_de_van_hoc', 'chu_de_van_hoc', 'image', '', '6812fc39d5e48_scence.jpg', 'Ảnh minh họa văn học', '1'),
('chu_de_van_hoc', 'chu_de_van_hoc', 'image', '', '68135def39fe1_slide2.jpg', 'Slide nội dung', '2'),
('tintuc001', 'tintuc001', 'text', 'Bài viết về khoa học tự nhiên trong đời sống.', '', '', '0'),
('tintuc001', 'tintuc001', 'image', '', '6812f8f0a3c8c_van học.jpg', 'Minh họa bài viết', '1'),
('chu_de_ai', 'chu_de_ai', 'text', 'Ứng dụng AI trong giáo dục hiện đại.', '', '', '0'),
('chu_de_ai', 'chu_de_ai', 'image', '', '6812fbafa92d9_van học.jpg', 'AI hỗ trợ học tập', '1'),
('tinmoi', 'tinmoi', 'image', '', '68135f10b3695_van học.jpg', 'Vi khuẩn xanh lây lan qua đường mũi', '0'),
('tinmoi', 'tinmoi', 'image', '', '68135f10b5060_anh3.jpg', 'Mức độ lây lan của vi rút rất nhanh và mạnh mẽ', '1'),
('ai_trong_giao_duc', 'ai_trong_giao_duc', 'text', 'AI đang làm thay đổi phương pháp học tập hiện đại.', '', '', '0'),
('ai_trong_giao_duc', 'ai_trong_giao_duc', 'image', '', '6813b96fbfea4_anhto.jpg', 'Mô phỏng công nghệ AI', '1'),
('ai_trong_giao_duc', 'ai_trong_giao_duc', 'image', '', '6813b96fc0c82_anhto.jpg', 'Ứng dụng AI trong lớp học', '2'),
('ai_trong_giao_duc', 'ai_trong_giao_duc', 'image', '', '6813b96fc1556_anhto.jpg', 'Học sinh tương tác cùng AI', '3'),
('ai_trong_giao_duc', 'ai_trong_giao_duc', 'text', 'AI giúp cá nhân hóa việc học, nâng cao hiệu quả giảng dạy và tối ưu hóa nội dung theo từng học sinh.', '', '', '4'),
('ai_trong_giao_duc', 'ai_trong_giao_duc', 'text', 'AI còn hỗ trợ giáo viên chấm bài, gợi ý bài giảng và quản lý lớp học hiệu quả hơn.', '', '', '5'),
('diachat01', '0', 'text', 'Bài viết về ảnh hưởng của động đất đến môi trường sống.', '', '', '1'),
('diachat01', '0', 'text', 'Tác động địa chất và các giải pháp giảm nhẹ.', '', '', '2'),
('diachat01', '0', 'image', '', '681479a3b45f9_1743305923-dong-dat-myanmar-4854-3820-wid', 'Hình ảnh động đất Myanmar', '3'),
('diachat01', '0', 'text', 'Vai trò của giáo dục trong phòng tránh thiên tai.', '', '', '4'),
('diachat01', '0', 'image', '', '681479a3b7073_aicap.jpg', 'Văn minh cổ và thiên nhiên khắc nghiệt', '5');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `article_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `danhmucc`
--

CREATE TABLE `danhmucc` (
  `iddanhmuc` varchar(55) NOT NULL,
  `title` varchar(1000) NOT NULL,
  `anh` varchar(55) NOT NULL,
  `hinhanh` varchar(55) NOT NULL,
  `mota` varchar(100) NOT NULL,
  `theloai` varchar(55) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `danhmucc`
--

INSERT INTO `danhmucc` (`iddanhmuc`, `title`, `anh`, `hinhanh`, `mota`, `theloai`) VALUES
('chu_de_khoa_hoc', 'Chủ đề khoa học mới', '', '68139f4d08f1b_Screenshot 2025-05-01 231424.png', 'Chủ đề giới thiệu khoa học', ''),
('Công nghệ AI', 'AI đang dần mạnh lên', '', '68139b68e8db7_anhai.jpg', 'Ứng dụng AI trong học tập', ''),
('8', 'Hóa học cơ bản', '', '68139bce1b948_download.jpg', 'Giới thiệu các khái niệm hóa học cơ bản', 'hoahoc'),
('9', 'Phản ứng hóa học', '', '68139bc03ab50_ảnh ls.jpg', 'Các loại phản ứng hóa học thường gặp', 'hoahoc'),
('10', 'Bảng tuần hoàn', '', '68139d6059f84_download.jpg', 'Giới thiệu bảng tuần hoàn các nguyên tố', 'hoahoc'),
('11', 'Hóa hữu cơ', '', '68139d57500f1_scence.jpg', 'Các hợp chất hữu cơ cơ bản', 'hoahoc'),
('12', 'Hóa vô cơ', '', '68139d4f402dd_hóa học.jpg', 'Các hợp chất vô cơ quan trọng', 'hoahoc'),
('11', 'Hóa hữu cơ', '11', '68139d57500f1_scence.jpg', 'Các hợp chất hữu cơ cơ bản', 'sinhhoc'),
('13', 'Hệ Mặt Trời', '', '68139d40693c2_trai dat.jpg', 'Khám phá các hành tinh trong hệ Mặt Trời', 'vutru'),
('14', 'Vụ Nổ Big Bang', '', '68139d3068ddb_vu tru.jpg', 'Lý thuyết về nguồn gốc vũ trụ', 'vutru'),
('15', 'Chiến tranh thế giới thứ 2', '', '68139d204fc3b_ct.jpg', 'Các sự kiện quan trọng trong WW2', 'lichsu'),
('16', 'Văn minh Ai Cập cổ đại', '', '68139d08d94bf_aicap.jpg', 'Những bí ẩn của nền văn minh sông Nile', 'lichsu'),
('17', 'Các châu lục trên Trái Đất', '', '68139ceb86ca5_i1.jpg', 'Đặc điểm địa lý các châu lục', 'dialy'),
('18', 'Khí hậu nhiệt đới', '', '68139cdb338c4_licensed-image.jpg', 'Đặc trưng khí hậu vùng nhiệt đới', 'dialy'),
('19', 'Truyện Kiều', '', '68139cca1694d_kieu.jpg', 'Kiệt tác văn học của Nguyễn Du', 'vanhoc'),
('20', 'Chí Phèo', '', '68139caaa47b1_CP.jpg', 'Tác phẩm kinh điển của Nam Cao', 'vanhoc'),
('21', 'Rừng Amazon', '', '68139c764e848_licensed-image.jpg', 'Lá phổi xanh của Trái Đất', 'traidat'),
('22', 'Biến đổi khí hậu', '', '68139c5429872_anh2.jpg', 'Những tác động đến Trái Đất', 'traidat'),
('23', 'Thiên hà Andromeda', '', '68139c4742e1d_thienha.jpg', 'Thiên hà láng giềng của chúng ta', 'vutru'),
('24', 'Vương triều nhà Nguyễn', '', '68139c122252c_VTNN.jpg', 'Triều đại phong kiến cuối cùng Việt Nam', 'lichsu'),
('Thí Nghiệm', 'Thí nghiệm có thú vị không???', '', '6812fb8253f59_i3.jpg', 'Những thí nghiệm khoa học vui nhộn giúp ta vừa học vừa thư giãn', 'hoahoc'),
('111', 'Cực quang huyền bí', 'cucquang.jpg', '6813b4384b458_hien tuong.jpg', 'Khám phá hiện tượng cực quang tuyệt đẹp ở các vùng cực.', 'hientuong'),
('1111', 'Hiện tượng nhật thực', 'nhatthuc.jpg', '6813b42f79913_trai dat.jpg', 'Giải thích khoa học về hiện tượng nhật thực toàn phần.', 'hientuong'),
('1711', 'Hiện tượng lốc xoáy', 'locxoay.jpg', '6813b4db75166_thienha.jpg', 'Sức mạnh khủng khiếp của những cơn lốc xoáy.', 'hientuong'),
('1121', 'Hóa học vui', '', '6813b45f2a684_hóa học.jpg', 'Hóa học đem lại niềm vui sau mỗi lần làm thí nghiệm', 'hoahoc'),
('1212', 'Hóa học hay', '', '6813b47bc6b61_scence.jpg', 'Hóa học hay học hóa???', 'hoahoc');

-- --------------------------------------------------------

--
-- Table structure for table `tintucc`
--

CREATE TABLE `tintucc` (
  `idtintuc` varchar(55) NOT NULL,
  `title` varchar(1000) NOT NULL,
  `anh` varchar(55) NOT NULL,
  `hinhanh` varchar(55) NOT NULL,
  `mota` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tintucc`
--

INSERT INTO `tintucc` (`idtintuc`, `title`, `anh`, `hinhanh`, `mota`) VALUES
('sinhhoc01', 'Sự phát triển của sinh học hiện đại', '', '6812f8f0a223b_sinhhoc.jpg', 'Sinh học trong môi trường đa nhân'),
('vatly01', 'Khám phá thế giới vật lý', '', '6812fbafa7326_vatly.png', 'Vật lý thú vị'),
('khoahoc01', 'Vai trò của người dùng trong công nghệ số', '', '6812fc39d47c2_usser.png', 'Ảnh người dùng được sử dụng phổ biến'),
('aihoc01', 'Ứng dụng AI trong học tập', '', '68135556793c6_anhai.jpg', 'AI hỗ trợ cá nhân hóa việc học và giảng dạy'),
('1', 'Tin tức công nghệ 2025', 'congnghe1.jpg', '68138a31539f4_cnai.jpg', 'Cập nhật xu hướng công nghệ mới nhất năm 2025.'),
('2', 'Khám phá vũ trụ', 'vutru.jpg', '68138a04eb201_kpvutru.jpg', 'Hành trình khám phá không gian ngoài vũ trụ.'),
('3', 'Phát minh mới trong y học', 'yhoc2025.jpg', '681389acde7fe_yhoc.jpg', 'Công nghệ mới hỗ trợ chữa bệnh hiệu quả hơn.'),
('4', 'Trí tuệ nhân tạo phát triển', 'ai2025.jpg', '681389586cc35_ai.jpg', 'AI đang thay đổi cách con người làm việc.'),
('5', 'Năng lượng tái tạo', 'nangluong.jpg', '681356608f817_slide2.jpg', 'Tiềm năng lớn từ năng lượng mặt trời và gió.'),
('6', 'Công nghệ thực tế ảo', 'vrtech.jpg', '6813564fbb50c_i3.jpg', 'Ứng dụng của VR trong giáo dục và giải trí.'),
('tinmoi', 'Vi khuẩn ecoli và nguy cơ lây lan', '', '681849ba483f8_sinhhoc.jpg', 'Sinh học đang từng bước phát triển'),
('giaoduc_ai01', 'Ảnh hưởng của giáo dục AI đến nhận thức học sinh', '', '681479a3b0be9_kieu.jpg', 'AI và giáo dục: mối liên hệ mới của thời đại số');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Thêm tài khoản admin (mật khẩu: admin123)
INSERT INTO `users` (`full_name`, `username`, `password`, `email`, `role`) VALUES
('Admin 123', 'admin123', '$2y$10$vrPxLRWp.yONPVWkRZz0.eOgm.iJGzxgBNZpHCB6zLpE.SqXQBMwe', 'admin@gmail.com', 'admin');

-- Thêm tài khoản user thường (mật khẩu: user123)
INSERT INTO `users` (`full_name`, `username`, `password`, `email`, `role`) VALUES
('User One', 'user1', '$2y$10$vrPxLRWp.yONPVWkRZz0.eOgm.iJGzxgBNZpHCB6zLpE.SqXQBMwe', 'user1@example.com', 'user');

-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
-- ALTER TABLE `comments`
--  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
