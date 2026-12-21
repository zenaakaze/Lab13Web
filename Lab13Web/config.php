<?php
// Sesuaikan dengan setelan MySQL di XAMPP/Laragon lu
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "lab10web");

// ===== Praktikum 13: debugging =====
// Error dicatat ke file logs/php-error.log, TIDAK ditampilkan ke pengguna.
// Alasan: warning/notice yang tercetak ke layar akan masuk ke body respons API
// dan menyebabkan "JSON parse error" di browser.
// Ubah ke true HANYA sementara saat debugging halaman HTML (bukan endpoint API).
define("APP_DEBUG", false);
ini_set("display_errors", APP_DEBUG ? "1" : "0");
ini_set("log_errors", "1");
ini_set("error_log", __DIR__ . "/logs/php-error.log");
error_reporting(E_ALL);
