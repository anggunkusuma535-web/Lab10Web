const keywordInput = document.getElementById('keyword');
const listContainer = document.getElementById('article-list');
const paginationContainer = document.getElementById('pagination');
const statusElement = document.getElementById('status');

const perPageInput = document.getElementById('per-page');
const sortInput = document.getElementById('sort');

let currentPage = 1;
let debounceTimer = null;

async function loadArticles(page = 1) {
    currentPage = page;

    const params = new URLSearchParams({
        q: keywordInput.value.trim(),
        page: String(currentPage),
        per_page: perPageInput.value,
        sort: sortInput.value
    });

    statusElement.textContent = 'Memuat data artikel...';

    try {
        const response = await fetch(
            `/Lab10Web/api/artikel-list.php?${params}`
        );

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message);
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

        // Membuat tombol pagination bernomor
        if (info.total_pages > 0) {
            for (let i = 1; i <= info.total_pages; i++) {
                const button = document.createElement('button');

                button.textContent = i;
                button.disabled = i === info.current_page;

                button.addEventListener('click', () => {
                    loadArticles(i);
                });

                paginationContainer.appendChild(button);
            }
        }

    } catch (error) {
        listContainer.textContent = 'Gagal memuat artikel.';
        statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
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

// Perubahan jumlah data
perPageInput.addEventListener('change', () => {
    loadArticles(1);
});

// Perubahan pengurutan
sortInput.addEventListener('change', () => {
    loadArticles(1);
});

// Memuat data pertama kali
loadArticles(1);