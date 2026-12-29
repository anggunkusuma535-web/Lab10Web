
<section class="container">

    <h2>Daftar Artikel</h2>

    <label for="keyword">Cari Artikel</label>
    <input
        type="search"
        id="keyword"
        placeholder="Ketik judul artikel..."
        autocomplete="off"
    >
<div>
    <label for="per-page">Jumlah data:</label>
    <select id="per-page">
        <option value="5">5</option>
        <option value="10" selected>10</option>
        <option value="20">20</option>
    </select>
</div>

<div>
    <label for="sort">Urutkan:</label>
    <select id="sort">
        <option value="terbaru">Terbaru</option>
        <option value="terlama">Terlama</option>
    </select>
</div>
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
