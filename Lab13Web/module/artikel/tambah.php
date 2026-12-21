<?php
$pesan = "";
$judul = trim($_POST["judul"] ?? "");
$isi = trim($_POST["isi"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        try {
            $db = new Database();
            if ($db->createArticle($judul, $isi) !== false) {
                header("Location: /Lab10Web/artikel/index");
                exit;
            }
            $pesan = "Gagal menyimpan artikel.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada server.";
        }
    }
}

$form = new Form("", "post");
$form->addField("judul", "Judul", "text", $judul);
$form->addTextarea("isi", "Isi", $isi);
?>
<h2>Tambah Artikel</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php $form->render("Simpan"); ?>
