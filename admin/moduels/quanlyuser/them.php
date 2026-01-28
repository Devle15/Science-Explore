
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm danh mục sản phẩm</title>
</head>
<body>
    <h2>aaa                   Thêm người dùng</h2>
    <form style="width:89%" action="quanlyuser/xuly.php" method="POST" enctype="multipart/form-data">

        <table border="1" width="50%" style="border-collapse: collapse;">
            <tr> 
                <td><label for="full_name">Tên người dùng</label></td>
                <td><input type="text" id="full_name" name="full_name" required></td>
            </tr>
            <tr>
                <td><label for="username">Tên tài khoản</label></td>
                <td><input type="text" id="username" name="username" required></td>
            </tr>
            <tr>
                <td><label for="password">Mật khẩu</label></td>
                <td><input type="password" id="password" name="password" required></td>
            </tr>
            <tr>
                <td><label for="email">Email</label></td>
                <td><input type="text" id="email" name="email" required></td>
            </tr>
            <tr>
                <td><label for="role">Vai trò</label></td>
                <td>
                    <select name="role" id="role" required>
                        <option value="">-- Chọn vai trò --</option>
                        <option value="user">Người dùng</option>
                        <option value="admin">Quản trị viên</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <input type="submit" name="themuser" value="Thêm người dùng">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>

</form>
</body>
</html>