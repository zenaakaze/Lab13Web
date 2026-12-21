<?php
$db = new Database();
$daftar = $db->getAllArticles();
?>
<h2>Daftar Artikel (Baseline P10: tanpa pagination, hanya untuk pengukuran performa)</h2>
<?php if (empty($daftar)): ?>
    <p>Belum ada artikel.</p>
<?php else: ?>
<table border="1" cellpadding="6">
    <tr>
        <th>No</th><th>Judul</th><th>Isi</th>
        <?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?>
    </tr>
    <?php foreach ($daftar as $i => $a): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($a["judul"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars(mb_strimwidth($a["isi"], 0, 120, "..."), ENT_QUOTES, "UTF-8") ?></td>
        <?php if (Auth::check()): ?>
        <td>
            <a href="/Lab10Web/artikel/ubah?id=<?= (int) $a["id"] ?>">Ubah</a>
            <form method="post" action="/Lab10Web/artikel/hapus" style="display:inline"
                  onsubmit="return confirm('Yakin hapus artikel ini?')">
                <input type="hidden" name="id" value="<?= (int) $a["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
