
const keywordInput = document.getElementById('keyword');
const listContainer = document.getElementById('article-list');
const paginationContainer = document.getElementById('pagination');
const statusElement = document.getElementById('status');

let currentPage = 1;
let debounceTimer = null;

async function loadArticles(page = 1) {
    currentPage = page;

    const keyword = keywordInput.value.trim();

    statusElement.textContent = 'Memuat data...';

    const params = new URLSearchParams({
        q: keyword,
        page: String(currentPage)
    });

    try {
        const response = await fetch(
            `/Lab10Web/api/artikel-list.php?${params}`
        );

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        listContainer.replaceChildren();
        paginationContainer.replaceChildren();

        if (result.data.length === 0) {
            listContainer.textContent = 'Artikel tidak ditemukan.';
        } else {
            result.data.forEach((artikel) => {
                const item = document.createElement('article');
                const title = document.createElement('h3');
                const content = document.createElement('p');

                title.textContent = artikel.judul;
                content.textContent = artikel.isi;

                item.append(title, content);
                listContainer.appendChild(item);
            });
        }

        const info = result.pagination;

        statusElement.textContent =
            `Menampilkan ${result.data.length} dari ${info.total} artikel`;

        if (info.total_pages > 0) {
            const previous = document.createElement('button');
            previous.textContent = 'Sebelumnya';
            previous.disabled = info.current_page <= 1;

            previous.addEventListener('click', () => {
                loadArticles(info.current_page - 1);
            });

            paginationContainer.append(previous);

            const label = document.createElement('span');
            label.textContent =
                ` Halaman ${info.current_page} dari ${info.total_pages} `;

            paginationContainer.append(label);

            const next = document.createElement('button');
            next.textContent = 'Berikutnya';
            next.disabled =
                info.current_page >= info.total_pages;

            next.addEventListener('click', () => {
                loadArticles(info.current_page + 1);
            });

            paginationContainer.append(next);
        }

    } catch (error) {
        listContainer.textContent = 'Gagal memuat artikel.';
        statusElement.textContent = error.message;
        paginationContainer.replaceChildren();

        console.error(error);
    }
}

// Pencarian dengan debounce
keywordInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(() => {
        loadArticles(1);
    }, 350);
});

// Memuat data pertama kali
loadArticles(1);
