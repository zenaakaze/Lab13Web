# Lab10Web - Praktikum 10 sampai 13

Satu project PHP modular yang dikembangkan bertahap:
- **Praktikum 10:** PHP OOP, class `Database` dan `Form`, front controller, routing whitelist, template, CRUD artikel
- **Praktikum 11:** registrasi, login, logout, session, hak akses (role)
- **Praktikum 12:** REST API, JSON, Fetch/AJAX
- **Praktikum 13:** testing, debugging, evaluasi performa dan usability + pagination dan pencarian AJAX

## Struktur
```
Lab10Web/
├── .htaccess
├── config.php
├── index.php                 (front controller + router)
├── class/    Database.php, Form.php, Auth.php
├── module/
│   ├── artikel/  index, tambah, ubah, hapus, api-demo
│   ├── auth/     register, login, logout
│   ├── dashboard/ index
│   ├── profil/   index
│   └── admin/    kelola
├── template/ header.php, sidebar.php, footer.php
├── api/      artikel.php
├── assets/js/ artikel-api.js
└── sql/      database.sql, migrasi_users.sql
```

## Cara Menjalankan
1. Taruh folder `Lab10Web` di `htdocs` (XAMPP). Nyalakan Apache dan MySQL.
2. Import `sql/database.sql` lewat phpMyAdmin.
3. Cek `config.php` (user/password MySQL).
4. Buka `http://localhost/Lab10Web/`.

## Skema Tabel
**artikel:** id (PK), judul, isi.
**users:** id (PK), nama, email (UNIQUE), password_hash (VARCHAR 255), role (VARCHAR 20, default `user`).

## Daftar Route
| Route | Akses |
|---|---|
| /artikel/index | publik |
| /artikel/tambah, /ubah, /hapus | wajib login |
| /artikel/api-demo | publik (tulis data butuh login) |
| /auth/register, /auth/login, /auth/logout | publik |
| /dashboard/index, /profil/index | wajib login |
| /admin/kelola | login + role admin (403 jika bukan) |

## API (Praktikum 12)
Base URL: `http://localhost/Lab10Web/api/artikel.php`

| Method | URL | Login | Body (JSON) | Sukses |
|---|---|---|---|---|
| GET | `/api/artikel.php` | tidak | - | 200 + daftar |
| GET | `/api/artikel.php?id=5` | tidak | - | 200 / 404 |
| POST | `/api/artikel.php` | ya | `{"judul","isi"}` | 201 + id |
| PUT | `?id=5` | ya | judul dan isi wajib | 200 |
| PATCH | `?id=5` | ya | judul dan/atau isi | 200 |
| DELETE | `?id=5` | ya | - | 200 / 404 |

Request tulis wajib membawa cookie session dan header `X-Requested-With: XMLHttpRequest` (perlindungan CSRF dasar).
Status yang dipakai: 200, 201, 400, 401, 403, 404, 405, 500.
Format: `{"success":true,"data":[...]}` atau `{"success":false,"message":"..."}`.

## Akun Admin Uji
Daftar lewat `/auth/register`, lalu di phpMyAdmin:
`UPDATE users SET role = 'admin' WHERE email = 'email-lu@example.com';`

## Screenshot
(Tempel: struktur direktori, registrasi, hash di database, login, dashboard, logout, akses tanpa login, uji role, JSON endpoint, Network tab GET/POST, uji POST tanpa login, data di database, input tidak valid)

## Kendala dan Solusi
(Isi dengan kendala yang benar-benar lu alami, minimal dua.)

---
## Jawaban Pertanyaan Praktikum 11
1. **Autentikasi vs otorisasi:** autentikasi memastikan siapa pengguna; otorisasi menentukan apa yang boleh diakses.
2. **Password tidak disimpan teks biasa:** jika database bocor, semua password langsung terbaca. Hash satu arah lebih aman.
3. **password_hash() vs password_verify():** yang pertama membuat hash (dengan salt) untuk disimpan; yang kedua mencocokkan password input dengan hash tersimpan.
4. **session_start():** memulai/melanjutkan session dan mengirim cookie session ID lewat header, jadi harus sebelum output, kalau tidak muncul *headers already sent*.
5. **session_regenerate_id(true):** mengganti session ID setelah login untuk mencegah session fixation; `true` menghapus session lama.
6. **Data di session:** id, nama, email, role. Jangan simpan password atau password_hash.
7. **Dashboard dicek di server:** kode sisi klien bisa dimanipulasi, hanya pemeriksaan server yang bisa dipercaya.
8. **Sembunyikan menu vs batasi route:** menyembunyikan menu hanya tampilan, URL tetap bisa diketik; pembatasan route menolak akses di server.
9. **Role tidak bebas dipilih saat registrasi:** siapa pun bisa jadi admin dan mengambil alih hak tertinggi.
10. **Alur login sampai dashboard:** POST email+password, `findUserByEmail()`, `password_verify()`, `session_regenerate_id(true)`, simpan ke `$_SESSION["user"]`, redirect ke dashboard, router `Auth::requireLogin()`, dashboard menampilkan data session.

## Jawaban Pertanyaan Praktikum 12
1. **API vs REST API:** API adalah antarmuka komunikasi antar perangkat lunak; REST API adalah API bergaya REST (berbasis resource dan method HTTP).
2. **Endpoint:** alamat URL resource yang menerima request.
3. **GET/POST/PUT-PATCH/DELETE:** baca; buat; ganti seluruh/sebagian; hapus.
4. **Kenapa JSON:** ringan, mudah dibaca, berbasis teks, didukung banyak bahasa, mudah diubah ke objek JS.
5. **JSON vs form-urlencoded:** JSON mendukung struktur bersarang dan tipe data, dibaca dari `php://input`; form-urlencoded pasangan `key=value` datar, terbaca di `$_POST`.
6. **Cek response.ok:** Fetch tidak error untuk status 4xx/5xx; tanpa cek, error server bisa dianggap sukses.
7. **JSON.stringify() dan response.json():** mengubah objek JS jadi string JSON untuk dikirim; membaca body response jadi objek JS.
8. **Validasi POST di server:** validasi JS bisa dilewati lewat Postman/cURL.
9. **CSRF:** browser otomatis mengirim cookie session, sehingga situs jahat bisa memicu request atas nama pengguna login.
10. **401/403/404/500:** belum login; tidak berhak; tidak ada; error server.

---
## Praktikum 13: Pagination dan Pencarian AJAX

### File Baru/Berubah
- `api/artikel-list.php`: endpoint JSON (parameter `q`, `page`, `per_page` 5/10/20, `sort` terbaru/terlama)
- `assets/js/artikel-list.js`: Fetch, debounce 350 ms, tombol halaman bernomor
- `module/artikel/index.php`: halaman daftar versi AJAX (Ubah/Hapus tetap ada untuk user login)
- `module/artikel/daftar-lengkap.php`: **baseline** daftar lama tanpa pagination, hanya untuk pengukuran performa "sebelum"
- `class/Database.php`: method `searchArticles()`
- `config.php`: error dicatat ke `logs/php-error.log`, tidak ditampilkan (`APP_DEBUG`)
- `sql/data_uji.sql` (29 baris, termasuk baris uji XSS/karakter khusus), `sql/data_uji_besar.sql` (300 baris untuk uji performa)

### Endpoint
`GET /Lab10Web/api/artikel-list.php?q=kata&page=1&per_page=10&sort=terbaru`
```json
{ "success": true, "data": [ {"id":1,"judul":"...","isi":"..."} ],
  "pagination": { "current_page":1, "per_page":10, "total":29, "total_pages":3 } }
```
Perilaku: `page` tidak valid -> 1; `page` melebihi total -> halaman terakhir; `per_page` di luar {5,10,20} -> 10; `sort` di luar whitelist -> terbaru; `q` > 100 karakter atau bukan string -> 400; method selain GET -> 405; error server -> 500 dengan pesan umum.

### Cara Menjalankan Data Uji
1. Import `sql/data_uji.sql` di phpMyAdmin (sekali saja).
2. Buka `http://localhost/Lab10Web/artikel/index`.
3. Untuk uji performa: import `sql/data_uji_besar.sql`, bandingkan `/artikel/daftar-lengkap` (sebelum) dengan `/artikel/index` (sesudah pagination).

### Laporan
Laporan pengujian (test case, hasil, performa, usability, analisis) ada di dokumen terpisah.
