<?php
    $mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
    if ($mysqli->connect_error) {
        die("Kết nối thất bại: " . $mysqli->connect_error);
    }
    
    $sql_sua = "SELECT * FROM users WHERE id = '".$_GET['id']."' LIMIT 1";
    $query_sua = mysqli_query($mysqli, $sql_sua);
    $row = mysqli_fetch_array($query_sua);
?>
 
<p>Chỉnh sửa danh mục sản phẩm</p>

<table style="width: 100%; border-collapse: collapse;" border="1">
    <form method="POST" action="quanlyuser/xuly.php" enctype="multipart/form-data">
        <tr>
            <td>Tên người dùng</td>
            <td><input type="text" value="<?php echo $row['full_name']; ?>" name="full_name"></td>
        </tr>
        <tr>
            <td>Tên tài khoản</td>
            <td><input type="text" value="<?php echo $row['username']; ?>" name="username"></td>
        </tr>
        <tr>
            <td>Mật khẩu</td>
            <td><input type="password" value="<?php echo $row['password']; ?>" name="password"></td>
        </tr>
        <tr>
            <td>email</td>
            <td><input type="text" value="<?php echo $row['email']; ?>" name="email"></td>
        </tr>
        <tr>
            <td>role</td>
            <td>
            <input type="radio" name="role" value="user" <?php if ($row['role'] == 'user') echo 'checked'; ?>> User
            <input type="radio" name="role" value="admin" <?php if ($row['role'] == 'admin') echo 'checked'; ?>> Admin
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <input type="submit" name="suauser" value="Sửa danh mục">
            </td>
        </tr>
    </form>
</table>