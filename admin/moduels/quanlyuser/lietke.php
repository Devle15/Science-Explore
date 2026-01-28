<link rel="stylesheet" href="index.css">

<?php 
$mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}

$sql_lietke = "SELECT * FROM users ORDER BY id ASC";
$query_lietke = mysqli_query($mysqli, $sql_lietke);
?>

<p style="margin-left: 80px; font-weight: bold;">Danh sách người dùng</p>

<table style="width: 1500px; margin-left:80px; border-collapse: collapse;" border="1">
    <tr>
        <th>ID</th>
        <th>Tên người dùng</th>
        <th>Tên tài khoản</th>
        <th>Email</th>
        <th>Vai trò</th>
        <th>Quản lý</th>
    </tr>
    <?php while ($row = mysqli_fetch_array($query_lietke)) { ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= htmlspecialchars($row['full_name']); ?></td>
        <td><?= htmlspecialchars($row['username']); ?></td>
        <td><?= htmlspecialchars($row['email']); ?></td>
        <td style="color: <?= $row['role'] == 'admin' ? 'red' : 'green' ?>;">
            <?= ucfirst($row['role']) ?>
        </td>
        <td>
            <a href="quanlyuser/xuly.php?id=<?= $row['id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này không?')">Xóa</a>
            |
            <a href="index.php?action=suauser&id=<?= $row['id']; ?>">Sửa</a>
        </td>
    </tr>
    <?php } ?>
</table>
