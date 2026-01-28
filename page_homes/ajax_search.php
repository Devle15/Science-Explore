<?php
header('Content-Type: application/json');

$mysqli = new mysqli("db", "root", "123123", "web-explore");
if ($mysqli->connect_errno) {
    echo json_encode(["error" => "Lỗi kết nối CSDL"]);
    exit();
}

if (isset($_GET['query'])) {
    $keyword = $mysqli->real_escape_string($_GET['query']);
    $results = [];

    // Bài viết chuyên đề
    $sql_danhmuc = "SELECT * FROM danhmucc WHERE title LIKE '%$keyword%' LIMIT 5";
    $res1 = $mysqli->query($sql_danhmuc);
    if ($res1) {
        while ($row = $res1->fetch_assoc()) {
            $results[] = [
                'title' => $row['title'],
                'image' => 'admin/moduels/quanlychitietbaiviet/uploads/' . $row['hinhanh'],
                'link' => 'index.php?page=chuyende&id=' . $row['iddanhmuc']
            ];
        }
    }

    // Bài viết tin tức
    $sql_tintuc = "SELECT * FROM tintucc WHERE title LIKE '%$keyword%' LIMIT 5";
    $res2 = $mysqli->query($sql_tintuc);
    if ($res2) {
        while ($row = $res2->fetch_assoc()) {
            $results[] = [
                'title' => $row['title'],
                'image' => 'admin/moduels/quanlytintuc/uploads/' . $row['anh'],
                'link' => 'index.php?page=tintuc&id=' . $row['idtintuc']
            ];
        }
    }

    echo json_encode($results);
} else {
    echo json_encode([]);
}
?>
