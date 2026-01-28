<?php
$conn = new mysqli('db', 'root', '123123', 'web-explore', 3306);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
