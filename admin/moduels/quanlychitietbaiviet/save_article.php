<?php 
ob_start(); // 🔰 Bắt đầu output buffering để tránh lỗi header

// Kết nối database
$mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}
 
// Xử lý khi form được submit
if (isset($_POST['themCTbaiviet'])) {
    $iddanhmuc = $mysqli->real_escape_string($_POST['iddanhmuc']);
    $title = $mysqli->real_escape_string($_POST['title']);
    $mota = $mysqli->real_escape_string($_POST['mota']);
    $theloai = $mysqli->real_escape_string($_POST['theloai']);
    $hinhanh = '';

    if(isset($_FILES['anh']) && $_FILES['anh']['error'] == 0) {
        $upload_dir = 'uploads/';
        $full_upload_dir = __DIR__ . '/' . $upload_dir;

        if (!file_exists($full_upload_dir)) {
            mkdir($full_upload_dir, 0777, true);
        }

        $hinhanh = uniqid() . '_' . $_FILES['anh']['name'];
        $hinhanh_tmp = $_FILES['anh']['tmp_name'];
        $target_path = $full_upload_dir . $hinhanh;

        move_uploaded_file($hinhanh_tmp, $target_path); // ✅ Không echo
    }

    $sql = "INSERT INTO danhmucc (iddanhmuc, title, hinhanh, mota, theloai)
            VALUES ('$iddanhmuc', '$title', '$hinhanh', '$mota', '$theloai')";
    
    if ($mysqli->query($sql)) {
        $article_id = $mysqli->insert_id;

        if (!empty($_POST['blocks'])) {
            foreach ($_POST['blocks'] as $block) {
                $block_type = $mysqli->real_escape_string($block['type']);
                $sort_order = (int)$block['sort_order'];
                $content = $mysqli->real_escape_string($block['content'] ?? '');
                $caption = $mysqli->real_escape_string($block['caption'] ?? '');
                $image_url = '';

                if ($block_type === 'image' && !empty($_FILES['blocks']['tmp_name'][$sort_order]['image'])) {
                    $file_name = uniqid() . '_' . basename($_FILES['blocks']['name'][$sort_order]['image']);
                    $target_file = $upload_dir . $file_name;

                    if (move_uploaded_file($_FILES['blocks']['tmp_name'][$sort_order]['image'], $target_file)) {
                        $image_url = $file_name;
                    }
                }

                $sql = "INSERT INTO chitietdanhmuc
                        (iddanhmuc, article_id, block_type, content, image_url, caption, sort_order)
                        VALUES
                        ('$iddanhmuc', '$article_id', '$block_type', '$content', '$image_url', '$caption', '$sort_order')";
                $mysqli->query($sql);
            }
        }

        header("Location: ../index.php?action=quanlychitietbaiviet&success=1");
        exit();
    } else {
        echo "Lỗi: " . $mysqli->error;
    }
}

// ================= XÓA BÀI VIẾT =================
if (isset($_GET['id'])) {
    $id = $mysqli->real_escape_string($_GET['id']);

    $sql_info = "SELECT hinhanh FROM danhmucc WHERE iddanhmuc = '$id'";
    $result = $mysqli->query($sql_info);
    $article = $result->fetch_assoc();

    $sql_blocks = "SELECT image_url FROM chitietdanhmuc WHERE iddanhmuc = '$id' AND block_type = 'image'";
    $blocks_result = $mysqli->query($sql_blocks);

    $sql_delete_blocks = "DELETE FROM chitietdanhmuc WHERE iddanhmuc = '$id'";
    if ($mysqli->query($sql_delete_blocks)) {
        $sql_delete_article = "DELETE FROM danhmucc WHERE iddanhmuc = '$id'";
        if ($mysqli->query($sql_delete_article)) {
            if (!empty($article['hinhanh'])) {
                $image_path = __DIR__ . '/uploads/' . $article['hinhanh'];
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }

            while ($block = $blocks_result->fetch_assoc()) {
                if (!empty($block['image_url'])) {
                    $block_image_path = __DIR__ . '/uploads/' . $block['image_url'];
                    if (file_exists($block_image_path)) {
                        unlink($block_image_path);
                    }
                }
            }

            header("Location: ../index.php?action=quanlychitietbaiviet&success=3");
            exit();
        } else {
            echo "Lỗi khi xóa bài viết: " . $mysqli->error;
        }
    } else {
        echo "Lỗi khi xóa các block: " . $mysqli->error;
    }
}

// ================= SỬA BÀI VIẾT =================
if (isset($_POST['suaCTbaiviet'])) {
    $iddanhmuc = $mysqli->real_escape_string($_POST['iddanhmuc']);
    $title = $mysqli->real_escape_string($_POST['title']);
    $mota = $mysqli->real_escape_string($_POST['mota']);
    $theloai = $mysqli->real_escape_string($_POST['theloai']);
    $hinhanh = $_POST['anh_cu'];

    if (isset($_FILES['hinhanh']) && $_FILES['hinhanh']['error'] == 0) {
        $upload_dir = 'uploads/';
        $full_upload_dir = __DIR__ . '/' . $upload_dir;

        if (!file_exists($full_upload_dir)) {
            mkdir($full_upload_dir, 0777, true);
        }

        $hinhanh = uniqid() . '_' . $_FILES['hinhanh']['name'];
        $hinhanh_tmp = $_FILES['hinhanh']['tmp_name'];
        $target_path = $full_upload_dir . $hinhanh;

        if (move_uploaded_file($hinhanh_tmp, $target_path)) {
            if (!empty($_POST['anh_cu'])) {
                $old_image_path = $full_upload_dir . $_POST['anh_cu'];
                if (file_exists($old_image_path)) {
                    unlink($old_image_path);
                }
            }
        }
    }

    $sql = "UPDATE danhmucc 
            SET theloai = '$theloai', title = '$title', hinhanh = '$hinhanh', mota = '$mota'
            WHERE iddanhmuc = '$iddanhmuc'";

    if ($mysqli->query($sql)) {
        $mysqli->query("DELETE FROM chitietdanhmuc WHERE iddanhmuc = '$iddanhmuc'");

        if (!empty($_POST['blocks'])) {
            foreach ($_POST['blocks'] as $block) {
                $block_type = $mysqli->real_escape_string($block['type']);
                $sort_order = (int)$block['sort_order'];
                $content = $mysqli->real_escape_string($block['content'] ?? '');
                $caption = $mysqli->real_escape_string($block['caption'] ?? '');
                $image_url = $block['existing_image'] ?? '';

                if ($block_type === 'image' && !empty($_FILES['blocks']['tmp_name'][$sort_order]['image'])) {
                    $file_name = uniqid() . '_' . basename($_FILES['blocks']['name'][$sort_order]['image']);
                    $target_file = __DIR__ . '/uploads/' . $file_name;

                    if (move_uploaded_file($_FILES['blocks']['tmp_name'][$sort_order]['image'], $target_file)) {
                        if (!empty($image_url)) {
                            $old_block_image = __DIR__ . '/uploads/' . $image_url;
                            if (file_exists($old_block_image)) {
                                unlink($old_block_image);
                            }
                        }
                        $image_url = $file_name;
                    }
                }

                $sql = "INSERT INTO chitietdanhmuc
                        (iddanhmuc, article_id, block_type, content, image_url, caption, sort_order)
                        VALUES
                        ('$iddanhmuc', '$iddanhmuc', '$block_type', '$content', '$image_url', '$caption', '$sort_order')";
                $mysqli->query($sql);
            }
        }

        header("Location: ../index.php?action=quanlychitietbaiviet&success=2");
        exit();
    } else {
        echo "Lỗi khi cập nhật bài viết: " . $mysqli->error;
    }
}

$mysqli->close();
ob_end_flush(); // 🔚 Kết thúc output buffering
?>