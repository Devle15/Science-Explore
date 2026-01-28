<?php
include('../../config.php');

if (!isset($mysqli)) {
    $mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
    if ($mysqli->connect_error) {
        die("Kết nối thất bại: " . $mysqli->connect_error);
    }
}

// THÊM TIN TỨC
if (isset($_POST['themtintuc'])) {
    $idtintuc = mysqli_real_escape_string($mysqli, $_POST['idtintuc']);
    $tentintuc = mysqli_real_escape_string($mysqli, $_POST['tentintuc']);
    $thutu = mysqli_real_escape_string($mysqli, $_POST['thutu']);
    $anHien = mysqli_real_escape_string($mysqli, $_POST['anHien']);
    $noidung = mysqli_real_escape_string($mysqli, $_POST['noidung']);

    // Xử lý ảnh
    $hinhanh = '';
    if (isset($_FILES['anh']) && $_FILES['anh']['error'] == 0) {
        $hinhanh = $_FILES['anh']['name'];
        $hinhanh_tmp = $_FILES['anh']['tmp_name'];
        move_uploaded_file($hinhanh_tmp, 'uploads/' . $hinhanh);
    }

    $sql_them = "INSERT INTO tintuc (idtintuc, tentintuc, thutu, anHien, anh, noidung) 
                 VALUES ('$idtintuc', '$tentintuc', '$thutu', '$anHien', '$hinhanh', '$noidung')";
    mysqli_query($mysqli, $sql_them);

    header('Location: ../index.php?action=quanlytintuc');
    exit();
}

// XÓA TIN TỨC
elseif (isset($_GET['idtintuc'])) {
    $id = mysqli_real_escape_string($mysqli, $_GET['idtintuc']);
    $sql_select = "SELECT anh FROM tintuc WHERE idtintuc = '$id' LIMIT 1";
    $query_select = mysqli_query($mysqli, $sql_select);
    $row = mysqli_fetch_array($query_select);

    if ($row && !empty($row['anh'])) {
        $file_path = 'uploads/' . $row['anh'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    $sql_xoa = "DELETE FROM tintuc WHERE idtintuc = '$id' LIMIT 1";
    mysqli_query($mysqli, $sql_xoa);

    header('Location: ../index.php?action=quanlytintuc');
    exit();
}

// SỬA TIN TỨC
elseif (isset($_POST['suatintuc'])) {
    $idtintuc = mysqli_real_escape_string($mysqli, $_POST['idtintuc']);
    $tentintuc = mysqli_real_escape_string($mysqli, $_POST['tentintuc']);
    $thutu = mysqli_real_escape_string($mysqli, $_POST['thutu']);
    $anHien = mysqli_real_escape_string($mysqli, $_POST['anHien']);
    $noidung = mysqli_real_escape_string($mysqli, $_POST['noidung']);

    $hinhanh = $_POST['anh_cu'] ?? '';

    if (isset($_FILES['anh']) && $_FILES['anh']['error'] == 0) {
        $hinhanh_moi = $_FILES['anh']['name'];
        $hinhanh_tmp = $_FILES['anh']['tmp_name'];

        if (!empty($_POST['anh_cu'])) {
            $file_path = 'uploads/' . $_POST['anh_cu'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        move_uploaded_file($hinhanh_tmp, 'uploads/' . $hinhanh_moi);
        $hinhanh = $hinhanh_moi;
    }

    $sql_sua = "UPDATE tintuc SET 
                    tentintuc = '$tentintuc',
                    thutu = '$thutu',
                    anHien = '$anHien',
                    anh = '$hinhanh',
                    noidung = '$noidung'
                WHERE idtintuc = '$idtintuc'";

    $result = mysqli_query($mysqli, $sql_sua);

    if ($result) {
        header('Location: ../index.php?action=quanlytintuc');
    } else {
        echo "Lỗi cập nhật: " . mysqli_error($mysqli);
    }
    exit();
}

else {
    echo "Không nhận được dữ liệu hợp lệ.";
}
?>
