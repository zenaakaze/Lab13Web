<?php
// Pemeriksaan role juga dilakukan di sini sebagai lapisan kedua
// (router di index.php sudah memanggil requireRole juga).
Auth::requireRole("admin");
$user = Auth::user();
?>
<h2>Kelola (Khusus Admin)</h2>
<p>Halo admin <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>,
halaman ini hanya bisa dibuka oleh role admin.</p>
