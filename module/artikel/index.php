
<section class="container">

    <h2>Daftar Artikel</h2>

    <label for="keyword">Cari Artikel</label>
    <input
        type="search"
        id="keyword"
        placeholder="Ketik judul artikel..."
        autocomplete="off"
    >

    <p id="status" aria-live="polite"></p>

    <div id="article-list">
        Data artikel akan ditampilkan di sini.
    </div>

    <nav
        id="pagination"
        aria-label="Navigasi halaman">
    </nav>

</section>

<script src="/Lab10Web/assets/js/artikel-list.js" defer></script>
