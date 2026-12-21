<section class="container" id="artikel-section" data-login="<?= Auth::check() ? '1' : '0' ?>">
    <h2>Daftar Artikel</h2>

    <p>
        <label for="keyword">Cari artikel</label>
        <input type="search" id="keyword" placeholder="Ketik judul artikel..."
               autocomplete="off" maxlength="100">
        <label for="per-page">Per halaman</label>
        <select id="per-page">
            <option value="5">5</option>
            <option value="10" selected>10</option>
            <option value="20">20</option>
        </select>
        <label for="sort">Urutkan</label>
        <select id="sort">
            <option value="terbaru" selected>Terbaru</option>
            <option value="terlama">Terlama</option>
        </select>
    </p>

    <p id="status" aria-live="polite"></p>
    <div id="article-list"></div>
    <nav id="pagination" aria-label="Navigasi halaman"></nav>
</section>
<script src="/Lab10Web/assets/js/artikel-list.js" defer></script>
