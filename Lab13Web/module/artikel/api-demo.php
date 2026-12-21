<h2>Daftar Artikel dari API</h2>
<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<h2>Tambah Artikel (tanpa reload)</h2>
<p><small>Menambah, mengubah, dan menghapus artikel membutuhkan login.</small></p>
<form id="form-artikel">
    <label for="judul">Judul</label>
    <input type="text" id="judul" maxlength="255" required>
    <label for="isi">Isi</label>
    <textarea id="isi" required></textarea>
    <button type="submit">Simpan Artikel</button>
</form>
<p id="pesan-api" aria-live="polite"></p>

<script src="/Lab10Web/assets/js/artikel-api.js" defer></script>
