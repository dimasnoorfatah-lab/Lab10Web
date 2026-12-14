# Lab10Web — Praktikum 10, 11, dan 12 (Integrasi REST API, JSON, & Fetch)

Aplikasi web modular berbasis PHP OOP + MySQLi dengan autentikasi sesi dan integrasi REST API (JSON + Fetch/AJAX).

## Struktur Direktori
- `api/artikel.php` — Endpoint REST API (`GET`, `POST`, `PUT`, `PATCH`, `DELETE`) dengan respons JSON murni.
- `assets/js/artikel-api.js` — Script Fetch API untuk membaca, menambah, mengubah, dan menghapus artikel tanpa reload halaman.
- `module/artikel/api-demo.php` — Halaman demo frontend pemanggil API (route `artikel/api-demo`).
- `module/artikel/` — Modul CRUD artikel Praktikum 10–11.
- `module/auth/` & `module/dashboard/` — Modul registrasi, login, logout, dan dashboard terproteksi.
- `class/` — `Database.php` (prepared statement & enkapsulasi koneksi), `Form.php`, `Auth.php`.
- `template/` — `header.php`, `sidebar.php`, `footer.php`.
- `database.sql` — Skema database `praktikum11` (`users` & `articles`).

## Cara Menjalankan Aplikasi
1. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
2. Buka `http://localhost/phpmyadmin`, buat/impor file `database.sql` (membuat database `praktikum11`, tabel `users` dan `articles`).
3. Sesuaikan kredensial database pada `config.php` jika diperlukan (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).
4. Buka aplikasi di browser:
   - Aplikasi utama: `http://localhost/Lab10Web-Praktikum11/Lab10Web/index.php`
   - Halaman Demo API (Fetch): `http://localhost/Lab10Web-Praktikum11/Lab10Web/index.php?route=artikel/api-demo`
   - Endpoint API langsung: `http://localhost/Lab10Web-Praktikum11/Lab10Web/api/artikel.php`
5. Untuk menguji `POST`, `PUT`, `PATCH`, dan `DELETE`, silakan **Registrasi** lalu **Login** terlebih dahulu melalui menu `Login`.

## Dokumentasi Endpoint API
Base endpoint: `/api/artikel.php`

| Method | URL | Autentikasi & CSRF | Request Body (JSON) | Status Sukses |
|---|---|---|---|---|
| `GET` | `/api/artikel.php` | Tidak | - | `200 OK` |
| `GET` | `/api/artikel.php?id=1` | Tidak | - | `200 OK` / `404 Not Found` |
| `POST` | `/api/artikel.php` | Login + `X-CSRF-Token` | `{"judul":"...","isi":"..."}` | `201 Created` |
| `PUT` | `/api/artikel.php?id=1` | Login + Pemilik/Admin + `X-CSRF-Token` | `{"judul":"...","isi":"..."}` | `200 OK` |
| `PATCH` | `/api/artikel.php?id=1` | Login + Pemilik/Admin + `X-CSRF-Token` | `{"judul":"..."}` atau `{"isi":"..."}` | `200 OK` |
| `DELETE` | `/api/artikel.php?id=1` | Login + Pemilik/Admin + `X-CSRF-Token` | - | `200 OK` |

### Autentikasi & Keamanan
- **Session Cookie**: Endpoint tulis (`POST`, `PUT`, `PATCH`, `DELETE`) memeriksa `$_SESSION['user']`. Jika belum login, API mengembalikan `401 Unauthorized` dalam format JSON (bukan redirect HTML).
- **Otorisasi**: Untuk `PUT`, `PATCH`, dan `DELETE`, hanya pemilik artikel (`user_id` cocok) atau pengguna dengan `role = 'admin'` yang diizinkan; selainnya mengembalikan `403 Forbidden`.
- **Perlindungan CSRF**: Request tulis wajib menyertakan header `X-CSRF-Token` yang cocok dengan `$_SESSION['csrf']`.
- **SQL Injection & XSS**: Semua query menggunakan MySQLi *prepared statement*, dan frontend merender teks menggunakan `textContent` agar karakter HTML tidak dieksekusi sebagai skrip.

### Format Respons JSON
- **Sukses (`GET`)**:
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 1,
        "judul": "Belajar API",
        "isi": "REST API menggunakan JSON dan HTTP method.",
        "user_id": 1,
        "penulis": "Budi",
        "created_at": "2026-12-14 13:00:00",
        "updated_at": "2026-12-14 13:00:00"
      }
    ]
  }
  ```
- **Sukses (`POST`)**:
  ```json
  {
    "success": true,
    "message": "Artikel berhasil ditambahkan",
    "id": 2
  }
  ```
- **Gagal (`400` / `401` / `403` / `404` / `405` / `500`)**:
  ```json
  {
    "success": false,
    "message": "Pesan error"
  }
  ```
