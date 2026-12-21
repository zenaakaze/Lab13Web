<?php
require_once __DIR__ . "/../config.php";

class Database
{
    private $conn;

    public function __construct()
    {
        // Error mysqli dilempar sebagai exception (ditangkap try/catch di modul & API)
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $this->conn->set_charset("utf8mb4");
    }

    // ===== Praktikum 10 + 12: CRUD artikel =====

    public function getAllArticles()
    {
        $result = $this->conn->query(
            "SELECT id, judul, isi FROM artikel ORDER BY id DESC"
        );
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getArticleById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi FROM artikel WHERE id = ? LIMIT 1"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function createArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $judul, $isi);
        return $stmt->execute() ? $stmt->insert_id : false;
    }

    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );
        $stmt->bind_param("ssi", $judul, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute() ? $stmt->affected_rows : false;
    }

    // ===== Praktikum 11: autentikasi =====

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    // ===== Praktikum 13: pencarian + pagination =====

    public function searchArticles($keyword, $page, $perPage, $sort = "terbaru")
    {
        // Escape wildcard LIKE agar "%" dan "_" dicari sebagai teks biasa
        $escaped = str_replace(["\\", "%", "_"], ["\\\\", "\\%", "\\_"], $keyword);
        $like = "%" . $escaped . "%";

        // 1) Hitung total data yang cocok
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?"
        );
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_assoc()["total"];
        $stmt->close();

        // 2) Hitung halaman; halaman di luar rentang dikembalikan ke halaman terakhir
        $totalPages = (int) ceil($total / $perPage);
        if ($totalPages > 0 && $page > $totalPages) {
            $page = $totalPages;
        }
        if ($page < 1) {
            $page = 1;
        }
        $offset = ($page - 1) * $perPage;

        // 3) Arah urutan hanya dari whitelist (bukan input bebas)
        $order = ($sort === "terlama") ? "ASC" : "DESC";

        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi FROM artikel WHERE judul LIKE ?
             ORDER BY id $order LIMIT ? OFFSET ?"
        );
        $stmt->bind_param("sii", $like, $perPage, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        $stmt->close();

        return [
            "items" => $items,
            "total" => $total,
            "page" => $page,
            "total_pages" => $totalPages
        ];
    }
}
