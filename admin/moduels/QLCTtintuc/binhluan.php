<div class="comment-form">
    <h3>Viết bình luận</h3>
    <input type="text" id="name-input" placeholder="Tên của bạn..." required>
    <textarea id="comment-input" placeholder="Viết bình luận của bạn..." required></textarea>
    <input type="hidden" id="article-id" value="<?= $_GET['id'] ?? 0 ?>">
    <button id="submit-comment">Gửi bình luận</button>

    <div id="comment-notification" style="display:none; margin-top: 10px; padding: 10px;
        border-radius: 4px; font-weight: bold;"></div>
</div>

<div id="comment-list" style="margin-top: 30px;"></div>

<style>
.comment-form {
    max-width: 500px;
    margin: 20px 0;
}
.comment-form input[type="text"],
.comment-form textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-bottom: 10px;
}
.comment-form button {
    padding: 10px 20px;
    background-color: #28a745;
    border: none;
    color: white;
    border-radius: 4px;
    cursor: pointer;
}
.comment-form button:hover {
    background-color: #218838;
}
.comment-item {
    background-color: #f1f1f1;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 4px;
}
.comment-item strong {
    display: block;
    margin-bottom: 5px;
}
</style>

<script>
document.getElementById('submit-comment').addEventListener('click', function () {
    const name = document.getElementById('name-input').value.trim();
    const comment = document.getElementById('comment-input').value.trim();
    const articleId = document.getElementById('article-id').value;
    const notification = document.getElementById('comment-notification');
    const commentList = document.getElementById('comment-list');

    if (!name || !comment) {
        showNotification("Vui lòng nhập tên và bình luận!", false);
        return;
    }

    fetch('QLCT/save_comment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `article_id=${articleId}&name=${encodeURIComponent(name)}&comment=${encodeURIComponent(comment)}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showNotification("🎉 Bình luận đã được gửi thành công!", true);
            appendComment(name, comment);
            document.getElementById('comment-input').value = '';
            document.getElementById('name-input').value = '';
        } else {
            showNotification(data.message || "Đã có lỗi xảy ra khi gửi bình luận.", false);
        }
    })
    .catch(err => {
        console.error('Lỗi:', err);
        showNotification("Lỗi kết nối khi gửi bình luận.", false);
    });

    function showNotification(message, success) {
        notification.textContent = message;
        notification.style.backgroundColor = success ? '#d4edda' : '#f8d7da';
        notification.style.color = success ? '#155724' : '#721c24';
        notification.style.border = success ? '1px solid #c3e6cb' : '1px solid #f5c6cb';
        notification.style.display = 'block';

        setTimeout(() => {
            notification.style.display = 'none';
        }, 4000);
    }

    function appendComment(name, content) {
        const commentDiv = document.createElement('div');
        commentDiv.className = 'comment-item';
        commentDiv.innerHTML = `<strong>${name}</strong><div>${content}</div>`;
        commentList.prepend(commentDiv);
    }
});
</script>
