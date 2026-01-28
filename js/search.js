document.addEventListener('DOMContentLoaded', function () {
    const input     = document.querySelector('#searchInput');
    const resultBox = document.querySelector('#liveResults');

    input.addEventListener('keyup', function () {
        let tukhoa = this.value.trim();
        if (tukhoa.length > 1) {
            fetch('page_homes/ajax_search.php?query=' + encodeURIComponent(tukhoa))
                .then(res => {
                    if (!res.ok) throw new Error(res.status);
                    return res.json();
                })
                .then(data => {
                    resultBox.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(item => {
                            const div = document.createElement('div');
                            div.classList.add('result-item');
                            div.innerHTML = `
                                <a href="${item.link}" style="display:flex; align-items:center; gap:10px;">
                                  <img src="${item.image}" width="40" height="40" />
                                  <span>${item.title}</span>
                                </a>
                            `;
                            resultBox.appendChild(div);
                        });
                    } else {
                        resultBox.innerHTML = '<div class="result-item">Không tìm thấy kết quả</div>';
                    }
                    resultBox.style.display = 'block';
                })
                .catch(err => {
                    console.error('Fetch error:', err);
                    resultBox.innerHTML = '<div class="result-item">Lỗi kết nối</div>';
                    resultBox.style.display = 'block';
                });
        } else {
            resultBox.innerHTML = '';
            resultBox.style.display = 'none';
        }
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.search-container')) {
            resultBox.style.display = 'none';
        }
    });
});
