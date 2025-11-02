document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById('searchInput');
    const suggestionBox = document.getElementById('suggestionBox');

    searchInput.addEventListener('input', function () {
        const query = this.value.trim();

        if (query.length > 1) {
            fetch('php/search_suggestion.php?term=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    let html = '';
                    if (data.length) {
                        html = '<ul>';
                        data.forEach(item => {
                            html += `
                                <li>
                                    <a href="php/kategori/detail-buku.php?id=${item.id}">
                                        <strong>${item.title}</strong><br>
                                        <span style="font-size: 13px; color: #666;">Penulis: ${item.author}</span>
                                    </a>
                                </li>`;
                        });
                        html += '</ul>';
                    } else {
                        html = '<div class="no-result">Tidak ditemukan</div>';
                    }
                    suggestionBox.innerHTML = html;
                    suggestionBox.style.display = 'block';
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    suggestionBox.style.display = 'none';
                });
        } else {
            suggestionBox.style.display = 'none';
        }
    });

    document.addEventListener('click', function (e) {
        if (!document.querySelector('.search-bar').contains(e.target)) {
            suggestionBox.style.display = 'none';
        }
    });
});
