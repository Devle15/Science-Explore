<?php
    $mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
    if ($mysqli->connect_error) {
        die("Kết nối thất bại: " . $mysqli->connect_error);
    }
    
    $sql_sua = "SELECT * FROM tintuc WHERE idtintuc = '".$_GET['idtintuc']."' LIMIT 1";
    $query_sua = mysqli_query($mysqli, $sql_sua);
    $row = mysqli_fetch_array($query_sua);
?>

<p>Chỉnh sửa tin tức</p>

<table style="width: 100%; border-collapse: collapse;" border="1">
    <form method="POST" action="quanlytintuc/xuly.php" enctype="multipart/form-data">
        <tr>
            <td>Tên danh mục</td>
            <td><input type="text" value="<?php echo $row['tentintuc']; ?>" name="tentintuc"></td>
        </tr>
        <tr>
            <td>Thứ tự</td>
            <td><input type="text" value="<?php echo $row['thutu']; ?>" name="thutu"></td>
        </tr>
        <tr>
            <td>Hình ảnh hiện tại</td>
            <td>
                <img src="quanlytintuc/uploads/<?php echo $row['anh']; ?>" width="100px">
                <input type="hidden" name="anh_cu" value="<?php echo $row['anh']; ?>">
            </td>
        </tr>
        <tr>
            <td>Hình ảnh mới</td>
            <td><input type="file" name="anh"></td>
        </tr>
        <tr>
            <td>Ẩn hiện</td>
            <td><input type="text" name="anHien" value="<?php echo $row['anHien']; ?>"></td>
        </tr>
        <tr>
            <td>Nội dung</td>
            <td>
                <textarea name="noidung" id="noidung"><?php echo htmlspecialchars($row['noidung']); ?></textarea>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <input type="hidden" name="idtintuc" value="<?php echo $row['idtintuc']; ?>">
                <input type="submit" name="suatintuc" value="Sửa tin tức">
            </td>
        </tr>
    </form>
</table>

<!-- CKEditor full toolbar -->
<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
<script>
    CKEDITOR.replace('noidung', {
        toolbar: [
            { name: 'document', items: ['Source', '-', 'Preview', 'Print'] },
            { name: 'clipboard', items: ['Undo', 'Redo'] },
            { name: 'styles', items: ['Format', 'Font', 'FontSize'] },
            { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
            { name: 'colors', items: ['TextColor', 'BGColor'] },
            { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent'] },
            { name: 'insert', items: ['Image', 'Table', 'Link', 'Unlink', 'Iframe'] },
            { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
        ],
        height: 350
    });
</script>
