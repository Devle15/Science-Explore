<?php
    $mysqli = new mysqli("db", "root", "123123", "web-explore", 3306);
    if ($mysqli->connect_error) {
        die("Kết nối thất bại: " . $mysqli->connect_error);
    }
    if (!isset($_GET['id'])) {
        die("Thiếu tham số ID bài viết");
    }
    $manh = $_GET['id'];
    $sql_sua = "SELECT * FROM tintucc WHERE idtintuc = '$manh'";
    $query_sua = mysqli_query($mysqli, $sql_sua);
    $row = mysqli_fetch_array($query_sua);

    // Lấy tất cả các block
    $sql_blocks = "SELECT * FROM chitiettintuc WHERE idtintuc = '$manh' ORDER BY sort_order ASC";
    $blocks_result = mysqli_query($mysqli, $sql_blocks);
    $blocks = [];
    while ($block = mysqli_fetch_assoc($blocks_result)) {
        $blocks[] = $block;
    }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa bài viết</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="quanlychitietbaiviet/manh.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
</head>
<body>
<div style="max-width: 800px; margin: 0 auto; padding: 20px;">
    <h2>Sửa bài viết</h2>
    <form action="QLCTtintuc/save_article.php" method="post" enctype="multipart/form-data">
        <div>
            <label>Tiêu đề bài viết</label>
            <input type="text" value="<?php echo htmlspecialchars($row['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" name="title">
        </div>

        <div>
            <label>Hình ảnh hiện tại</label>
            <?php if (!empty($row['hinhanh'])): ?>
                <div>
                    <img src="QLCTtintuc/uploads/<?php echo $row['hinhanh']; ?>" width="100px">
                    <input type="hidden" name="anh_cu" value="<?php echo htmlspecialchars($row['hinhanh'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
            <?php endif; ?>
        </div>

        <div>
            <label>Hình ảnh mới</label>
            <input type="file" name="hinhanh">
        </div>

        <div>
            <label>Mô tả</label>
            <input type="text" value="<?php echo htmlspecialchars($row['mota'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" name="mota">
        </div>

        <input type="hidden" name="idtintuc" value="<?php echo $row['idtintuc']; ?>">

        <h3>Nội dung chi tiết</h3>
        <div id="blocks">
            <?php
            $blockIndex = 0;
            foreach ($blocks as $block):
                ?>
                <div class="block">
                    <div class="block-header">
                        <span class="block-type"><?php echo ($block['block_type'] === 'text') ? 'Đoạn văn' : 'Hình ảnh'; ?></span>
                        <button type="button" class="remove-block" onclick="this.parentNode.parentNode.remove()">
                            <i class="fas fa-times"></i> Xóa
                        </button>
                    </div>
                    <input type="hidden" name="blocks[<?php echo $blockIndex; ?>][type]" value="<?php echo $block['block_type']; ?>">
                    <input type="hidden" name="blocks[<?php echo $blockIndex; ?>][sort_order]" value="<?php echo $blockIndex; ?>">

                    <?php if ($block['block_type'] === 'text'): ?>
                        <textarea id="editor_<?php echo $blockIndex; ?>"
                                  name="blocks[<?php echo $blockIndex; ?>][content]"
                                  class="ckeditor" required><?php echo htmlspecialchars($block['content'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <?php elseif ($block['block_type'] === 'image'): ?>
                        <div style="margin-bottom: 10px;">
                            <label>Hình ảnh hiện tại:</label>
                            <?php if (!empty($block['image_url'])): ?>
                                <div>
                                    <img src="QLCTtintuc/uploads/<?php echo $block['image_url']; ?>" style="max-width: 200px; max-height: 200px;">
                                    <input type="hidden" name="blocks[<?php echo $blockIndex; ?>][existing_image]"
                                           value="<?php echo htmlspecialchars($block['image_url'], ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            <?php endif; ?>
                        </div>
                        <div style="margin-bottom: 10px;">
                            <label>Hình ảnh mới:</label>
                            <input type="file" name="blocks[<?php echo $blockIndex; ?>][image]" accept="image/*">
                        </div>
                        <div>
                            <label>Chú thích:</label>
                            <input type="text" name="blocks[<?php echo $blockIndex; ?>][caption]"
                                   value="<?php echo htmlspecialchars($block['caption'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    <?php endif; ?>
                </div>
                <?php
                $blockIndex++;
            endforeach;
            ?>
        </div>

        <div class="block-actions">
            <button type="button" onclick="addTextBlock()"><i class="fas fa-paragraph"></i> Thêm đoạn văn</button>
            <button type="button" onclick="addImageBlock()"><i class="fas fa-image"></i> Thêm ảnh</button>
        </div>

        <div style="margin-top: 30px;">
            <input type="submit" name="suaCTtintuc" value="Lưu bài viết" style="padding: 10px 20px; font-size: 16px;">
        </div>
    </form>
</div>

<script>
    let blockIndex = <?php echo $blockIndex; ?>;

    function addTextBlock(content = '') {
        const div = document.createElement('div');
        div.className = 'block';
        const textareaId = 'editor_' + blockIndex;
        div.innerHTML = `
            <div class="block-header">
                <span class="block-type">Đoạn văn</span>
                <button type="button" class="remove-block" onclick="this.parentNode.parentNode.remove()">
                    <i class="fas fa-times"></i> Xóa
                </button>
            </div>
            <input type="hidden" name="blocks[${blockIndex}][type]" value="text">
            <input type="hidden" name="blocks[${blockIndex}][sort_order]" value="${blockIndex}">
            <textarea id="${textareaId}" name="blocks[${blockIndex}][content]" class="ckeditor" required>${content}</textarea>
        `;
        document.getElementById('blocks').appendChild(div);
        CKEDITOR.replace(textareaId);
        blockIndex++;
    }

    function addImageBlock(imageUrl = '', caption = '') {
        const div = document.createElement('div');
        div.className = 'block';
        div.innerHTML = `
            <div class="block-header">
                <span class="block-type">Hình ảnh</span>
                <button type="button" class="remove-block" onclick="this.parentNode.parentNode.remove()">
                    <i class="fas fa-times"></i> Xóa
                </button>
            </div>
            <input type="hidden" name="blocks[${blockIndex}][type]" value="image">
            <input type="hidden" name="blocks[${blockIndex}][sort_order]" value="${blockIndex}">
            <div style="margin-bottom: 10px;">
                <label>Hình ảnh:</label>
                <input type="file" name="blocks[${blockIndex}][image]" accept="image/*">
                ${imageUrl ? `<input type="hidden" name="blocks[${blockIndex}][existing_image]" value="${imageUrl}">` : ''}
            </div>
            <div>
                <label>Chú thích:</label>
                <input type="text" name="blocks[${blockIndex}][caption]" value="${caption}">
            </div>
            ${imageUrl ? `<div style="margin-top: 10px;">
                <img src="QLCTtintuc/uploads/${imageUrl}" style="max-width: 200px; max-height: 200px;">
            </div>` : ''}
        `;
        document.getElementById('blocks').appendChild(div);
        blockIndex++;
    }

    // Kích hoạt CKEditor cho các textarea có sẵn
    document.addEventListener('DOMContentLoaded', function () {
        // Đợi đến khi script ckeditor.js thực sự load xong
        if (typeof CKEDITOR !== 'undefined') {
            document.querySelectorAll('textarea.ckeditor').forEach(textarea => {
                CKEDITOR.replace(textarea.id);
            });
        } else {
            console.error("CKEDITOR chưa được load.");
        }
    });
</script>
</body>
</html>
