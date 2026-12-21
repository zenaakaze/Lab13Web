<?php
// Hapus hanya lewat POST (operasi yang mengubah data tidak lewat link GET)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    if ($id && $id > 0) {
        try {
            $db = new Database();
            $db->deleteArticle($id);
        } catch (Throwable $e) {
            error_log($e->getMessage());
        }
    }
}
header("Location: /Lab10Web/artikel/index");
exit;
