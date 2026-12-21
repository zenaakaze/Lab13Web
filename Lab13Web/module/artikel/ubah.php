<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$pesan = "";

if (!$id || $id < 1) {
    http_response_code(400);
    echo "<h2>400 - ID tidak valid</h2>";
    return;
}

try {
    $db = new Database();
    $artikel = $db->getArticleById($id);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "<h2>Terjadi kesalahan pada server.</h2>";
    return;
}

if (!$artikel) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
        $artikel["judul"] = $judul;
        $artikel["isi"] = $isi;
    } else {
        try {
            $db->updateArticle($id, $judul, $isi);
            header("Location: /Lab10Web/artikel/index");
            exit;
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada server.";
        }
    }
}

$form = new Form("", "post");
$form->addField("judul", "Judul", "text", $artikel["judul"]);
$form->addTextarea("isi", "Isi", $artikel["isi"]);
?>
<h2>Ubah Artikel</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php $form->render("Perbarui"); ?>
