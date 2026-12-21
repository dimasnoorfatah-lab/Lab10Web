# Praktikum 12 — REST API, Fetch, dan Pengujian CRUD
---
## Nama : Fadhil Syafiq Abdullah
## NIM : 312510161
## Kelas : I251B
## Mata Kuliah : Pemrograman Web


## 1. Deskripsi

Pada Praktikum 12, aplikasi CRUD artikel dikembangkan menggunakan REST API berbasis PHP dan JavaScript Fetch. Pengembangan ini memungkinkan frontend mengambil dan mengirim data ke server dalam format JSON tanpa perlu memuat ulang halaman.

Endpoint API dilengkapi autentikasi berbasis session. Pengunjung dapat melihat data artikel tanpa login, sedangkan operasi penambahan, perubahan, dan penghapusan data hanya dapat dilakukan oleh pengguna yang sudah login.

## 2. Endpoint API

**URL Endpoint:**

```text
http://localhost/lab10_php_oop/tugas_integrasi/api/artikel.php
```

**Lokasi file:** `tugas_integrasi/api/artikel.php`  
**Format data:** JSON (`application/json`).

### Daftar Method

| Method | Fungsi | Autentikasi |
|---|---|---|
| GET | Mengambil seluruh data artikel atau artikel berdasarkan ID | Tidak wajib |
| POST | Menambahkan artikel baru | Wajib login |
| PUT | Memperbarui data artikel | Wajib login |
| PATCH | Memperbarui sebagian data artikel | Wajib login |
| DELETE | Menghapus artikel berdasarkan ID | Wajib login |

### Contoh Request POST

```json
{
  "judul": "Judul Artikel",
  "isi": "Isi artikel",
  "status": "draft",
  "kategori_id": null,
  "tag": "API, testing"
}
```

### Contoh Request PATCH

```json
{
  "id": 1,
  "judul": "Artikel Diperbarui dengan PATCH"
}
```

### Contoh Response Berhasil

```json
{
  "success": true,
  "message": "Artikel berhasil ditambahkan.",
  "data": {
    "id": 2,
    "judul": "Judul Artikel",
    "status": "draft"
  }
}
```

## 3. HTTP Status dan Validasi

| Status | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 400 | Format JSON tidak valid |
| 401 | Pengguna belum login |
| 404 | Data tidak ditemukan |
| 422 | Input tidak memenuhi validasi |
| 405 | Method tidak diizinkan |
| 500 | Kesalahan server |

Validasi yang diterapkan:

- Judul dan isi artikel wajib diisi.
- Judul maksimal 180 karakter.
- Status hanya menerima `draft` atau `publikasi`.
- Kategori harus menggunakan ID kategori yang valid.
- Operasi perubahan data memerlukan autentikasi session.

## 4. Implementasi JavaScript Fetch

Frontend menggunakan JavaScript Fetch untuk mengambil data artikel melalui GET dan menambah artikel melalui POST. Halaman juga menangani beberapa kondisi, yaitu:

- **Loading state:** ditampilkan ketika proses pengambilan data sedang berlangsung.
- **Empty state:** ditampilkan ketika belum ada artikel.
- **Error state:** ditampilkan ketika request gagal.
- **Hasil request:** ditampilkan setelah proses pengambilan atau penambahan artikel selesai.

Penambahan artikel dilakukan tanpa reload halaman sehingga data dapat langsung diperbarui pada tampilan.

## 5. Dokumentasi Pengujian dan Screenshot

Seluruh bukti pengujian Praktikum 12 disimpan di folder `images/`.

### 5.1 Tampilan Frontend dan Empty State

![Frontend dan Empty State](images/01-frontend-empty-state.png)

Menampilkan halaman Demo API Artikel yang mengambil daftar artikel menggunakan JavaScript Fetch. Ketika belum terdapat data, halaman menampilkan informasi bahwa daftar artikel masih kosong.

### 5.2 Pengujian GET melalui Network

![Pengujian GET melalui Network](images/02-network-get.png)

Menunjukkan request GET ke endpoint API melalui filter Fetch/XHR pada tab Network di Developer Tools. Bagian ini digunakan untuk memeriksa request, status HTTP, dan response JSON dari server.

### 5.3 Pengujian POST Berhasil

![Pengujian POST Berhasil](images/03-post-berhasil.png)

Menunjukkan proses penambahan artikel menggunakan method POST. Data dikirim dalam format JSON dan berhasil disimpan tanpa reload halaman. Server memberikan response berhasil dengan status HTTP 201 Created.

### 5.4 Pengujian POST Tanpa Login

![Pengujian POST Tanpa Login](images/04-post-tanpa-login.png)

Pengujian dilakukan menggunakan browser Incognito agar request tidak membawa session login. Server menolak operasi POST dan mengembalikan HTTP 401 Unauthorized dengan pesan bahwa pengguna harus login terlebih dahulu.

### 5.5 Pengujian Validasi Input

![Pengujian Validasi Input](images/05-validasi-input-422.png)

Pengujian dilakukan dengan mengirimkan data artikel yang memiliki judul dan isi kosong. Server menolak input tersebut dengan HTTP 422 Unprocessable Entity karena tidak memenuhi validasi.

### 5.6 Bukti Data Tersimpan di Database

![Data Artikel di Database](images/06-data-database.png)

Menampilkan data artikel yang berhasil disimpan pada database `lab10_modular`, tabel `artikel`. Pemeriksaan dilakukan melalui phpMyAdmin pada tab Browse/Jelajahi.

### 5.7 Pengujian PUT

![Pengujian PUT](images/07-pengujian-put.png)

Menunjukkan pengujian method PUT untuk memperbarui data artikel berdasarkan ID. Request yang valid diproses server dan menghasilkan response HTTP 200 OK.

### 5.8 Pengujian PATCH

![Pengujian PATCH](images/08-pengujian-patch.png)

Menunjukkan pengujian method PATCH untuk memperbarui sebagian data artikel tanpa mengirim ulang seluruh field. Pengujian menghasilkan response HTTP 200 OK.

### 5.9 Pengujian DELETE

![Pengujian DELETE](images/09-pengujian-delete.png)

Menunjukkan pengujian method DELETE untuk menghapus artikel berdasarkan ID. Server memberikan response HTTP 200 OK apabila proses penghapusan berhasil.

### 5.10 Verifikasi Data Setelah DELETE

![Verifikasi Data Setelah DELETE](images/10-data-terhapus.png)

Pemeriksaan ulang dilakukan melalui phpMyAdmin pada tabel `artikel`. Artikel dengan ID yang diuji sudah tidak muncul sehingga proses penghapusan berhasil diverifikasi.

## 6. Cara Menjalankan Aplikasi

1. Simpan project di folder `htdocs` XAMPP.
2. Aktifkan Apache dan MySQL.
3. Impor database `lab10_modular` beserta tabel yang dibutuhkan.
4. Periksa konfigurasi koneksi database pada `tugas_integrasi/config.php`.
5. Pastikan Apache mendukung `mod_rewrite`.
6. Buka halaman Demo API melalui:

   ```text
   http://localhost/lab10_php_oop/tugas_integrasi/artikel/api-demo
   ```

7. GET dapat diuji tanpa login.
8. Untuk menguji POST, PUT, PATCH, dan DELETE, lakukan login menggunakan akun Praktikum 11.

## 7. Kendala dan Langkah Debugging

1. **Pengujian POST tanpa login:** Pengujian awal masih menggunakan browser yang memiliki session login. Pengujian diulang menggunakan Incognito agar request tidak membawa session dan server mengembalikan HTTP 401.
2. **Memeriksa request Fetch:** Tab Network dibuka sebelum request dijalankan, kemudian filter Fetch/XHR dipilih untuk melihat request API.
3. **Validasi input:** Pengujian dilakukan dengan mengirim judul dan isi artikel kosong sehingga server memberikan HTTP 422.
4. **Memeriksa penyimpanan data:** Data diperiksa melalui phpMyAdmin pada database `lab10_modular`, tabel `artikel`.
5. **Memastikan DELETE:** Setelah proses penghapusan, tabel artikel diperiksa kembali untuk memastikan data dengan ID terkait sudah tidak tersedia.

## 8. Kesimpulan

Praktikum 12 mengembangkan aplikasi CRUD artikel menggunakan REST API dan JavaScript Fetch. Endpoint mendukung method GET, POST, PUT, PATCH, dan DELETE dengan format pertukaran data JSON.

Penerapan autentikasi session memastikan operasi perubahan data hanya dapat dilakukan oleh pengguna yang sudah login. Validasi input serta pengujian melalui Network dan phpMyAdmin digunakan untuk memeriksa bahwa proses API berjalan sesuai kebutuhan.

---

# Praktikum 13 — Testing, Debugging, Evaluasi Performa, dan Usability

## 1. Deskripsi

Praktikum 13 melanjutkan aplikasi Lab10Web dari Praktikum 12. Fokus pengembangan pada bagian ini adalah pengujian kualitas aplikasi serta penambahan pencarian dan pagination artikel menggunakan Fetch API/AJAX. Pengembangan tetap menggunakan database `lab10_modular` dan tabel `artikel` yang sudah tersedia.

## 2. Fitur yang Dikembangkan

- Pencarian artikel berdasarkan **judul maupun isi** tanpa reload halaman.
- Debounce pencarian selama 350 ms agar request tidak dikirim untuk setiap ketikan.
- Pagination bernomor dengan tombol Sebelumnya/Berikutnya.
- Pilihan 5, 10, atau 20 data per halaman yang divalidasi di server.
- Pengurutan Terbaru/Terlama melalui whitelist kolom/arah pengurutan.
- Indikator loading, hasil kosong, dan pesan ketika request gagal.
- Request lama dibatalkan ketika pencarian baru dilakukan.
- Data hasil API dimasukkan ke halaman menggunakan `textContent`.
- Query pencarian, LIMIT, dan OFFSET menggunakan prepared statement.

## 3. Struktur File Praktikum 13

```text
tugas_integrasi/
├── api/
│   ├── artikel.php
│   └── artikel-list.php       # Endpoint pencarian dan pagination
├── assets/
│   ├── js/
│   │   ├── artikel-api.js
│   │   └── artikel-list.js    # Fetch, debounce, render, pagination
│   └── style.css
└── module/
    └── artikel/
        └── index.php         # Halaman daftar artikel AJAX
```

## 4. URL Pengujian Lokal

Pastikan Apache dan MySQL aktif di XAMPP. Project berada di `C:\xampp\htdocs\lab10_php_oop`.

| Halaman/Endpoint | URL |
|---|---|
| Daftar artikel dengan AJAX | `http://localhost/lab10_php_oop/tugas_integrasi/artikel/index` |
| Endpoint JSON pagination | `http://localhost/lab10_php_oop/tugas_integrasi/api/artikel-list.php` |
| Endpoint pencarian contoh | `http://localhost/lab10_php_oop/tugas_integrasi/api/artikel-list.php?q=teknologi&page=1&per_page=5` |
| Halaman login | `http://localhost/lab10_php_oop/tugas_integrasi/auth/login` |

Endpoint pagination mengembalikan JSON dengan properti `success`, `data`, `pagination`, dan `filters`. Parameter yang tersedia:

| Parameter | Aturan |
|---|---|
| `q` | Kata kunci opsional, dicari pada kolom `judul` dan `isi` |
| `page` | Bilangan bulat positif; default 1 |
| `per_page` | Hanya 5, 10, atau 20; default 10 |
| `sort` | Hanya `terbaru` atau `terlama`; default `terbaru` |

Contoh response sukses:

```json
{
  "success": true,
  "data": [],
  "pagination": {
    "current_page": 1,
    "per_page": 10,
    "total": 0,
    "total_pages": 0,
    "has_previous": false,
    "has_next": false
  },
  "filters": {"q": "", "sort": "terbaru"}
}
```

## 5. Cara Kerja LIMIT, OFFSET, Fetch API, dan Debounce

- **LIMIT** membatasi jumlah artikel yang dikirim dalam satu halaman. Nilainya berasal dari pilihan 5, 10, atau 20 yang sudah divalidasi di server.
- **OFFSET** menentukan posisi awal data, dihitung dari `(halaman - 1) × jumlah_data_per_halaman`.
- **Fetch API** mengirim parameter pencarian dan pagination ke `artikel-list.php`, kemudian menerima response JSON untuk memperbarui daftar artikel tanpa reload penuh.
- **Debounce** memberi jeda 350 ms setelah pengguna berhenti mengetik sebelum request pencarian dikirim. Request yang sudah tidak relevan dibatalkan.
- Saat kata kunci, jumlah data, atau pengurutan berubah, halaman dikembalikan ke halaman pertama.

## 6. Test Case Fungsional Aplikasi (Minimal 10)

Tabel berikut merupakan rencana pengujian yang harus dijalankan pada browser lokal. Isi kolom hasil aktual, status, dan bukti setelah pengujian benar-benar dilakukan. Jangan mengubah status menjadi PASS sebelum hasilnya diamati.

| ID | Fitur | Langkah/Data Uji | Hasil yang diharapkan | Hasil aktual | Status/Bukti |
|---|---|---|---|---|---|
| TC-01 | Login valid | Login dengan akun uji yang benar | Masuk dan diarahkan sesuai hak akses | Isi saat uji | Belum diuji |
| TC-02 | Login tidak valid | Masukkan password salah | Login ditolak tanpa membocorkan informasi sensitif | Isi saat uji | Belum diuji |
| TC-03 | Akses tanpa sesi | Buka dashboard tanpa login | Dialihkan ke login/akses ditolak | Isi saat uji | Belum diuji |
| TC-04 | Logout | Logout lalu tekan Back dan akses halaman terlindungi | Sesi berakhir dan halaman terlindungi tidak dapat digunakan | Isi saat uji | Belum diuji |
| TC-05 | Validasi form | Kirim form artikel dengan field wajib kosong | Validasi tampil dan data tidak tersimpan | Isi saat uji | Belum diuji |
| TC-06 | Create artikel | Tambahkan artikel uji yang valid | Artikel tersimpan dan tampil pada daftar | Isi saat uji | Belum diuji |
| TC-07 | Update artikel | Ubah atribut artikel uji | Perubahan tersimpan dan ditampilkan | Isi saat uji | Belum diuji |
| TC-08 | Delete artikel | Hapus artikel uji yang disiapkan | Data uji tidak lagi tampil | Isi saat uji | Belum diuji |
| TC-09 | API berhasil | Buka endpoint list dengan parameter valid | HTTP 200 dan JSON sukses berisi data serta pagination | Isi saat uji | Belum diuji |
| TC-10 | API gagal | Kirim `page=abc` atau `per_page=100` | HTTP 400 dan pesan JSON yang aman | Isi saat uji | Belum diuji |

## 7. Pengujian Tambahan AJAX (AJ-01 sampai AJ-08)

| ID | Skenario | Langkah | Hasil yang diharapkan | Hasil aktual/Status |
|---|---|---|---|---|
| AJ-01 | Halaman pertama | Buka daftar artikel | Maksimal sesuai pilihan per halaman dan informasi halaman benar | Isi setelah uji |
| AJ-02 | Halaman berikutnya | Klik Berikutnya/nomor halaman | Data halaman berubah tanpa reload penuh | Isi setelah uji |
| AJ-03 | Halaman sebelumnya | Klik Sebelumnya | Kembali ke halaman sebelumnya | Isi setelah uji |
| AJ-04 | Pencarian cocok | Cari kata yang ada di judul atau isi | Hanya artikel yang cocok ditampilkan | Isi setelah uji |
| AJ-05 | Pencarian tidak cocok | Cari kata acak yang tidak ada | Pesan Data tidak ditemukan tampil | Isi setelah uji |
| AJ-06 | Pencarian dari halaman akhir | Pindah ke halaman akhir lalu ubah kata kunci | Pencarian dimulai dari halaman 1 | Isi setelah uji |
| AJ-07 | Input kosong | Hapus kata kunci | Semua artikel ditampilkan kembali dengan pagination | Isi setelah uji |
| AJ-08 | Request gagal | Matikan Apache sementara atau ubah URL endpoint untuk pengujian | Pesan gagal tampil dan halaman tidak crash | Isi setelah uji |

## 8. Pemeriksaan Developer Tools

1. Buka daftar artikel, tekan `F12`, lalu pilih tab **Network** dan filter **Fetch/XHR**.
2. Ketik kata kunci. Pastikan request menuju `api/artikel-list.php` dan query string memuat `q`, `page`, `per_page`, serta `sort`.
3. Periksa HTTP status dan response JSON. Respons sukses harus memiliki `success`, `data`, dan `pagination`.
4. Ketik beberapa karakter dengan cepat. Periksa bahwa debounce mengurangi request yang dikirim; request lama dapat dibatalkan.
5. Periksa Console dan pastikan tidak ada error JavaScript yang tidak tertangani.
6. Uji judul artikel berisi teks seperti `<script>alert(1)</script>` sebagai data uji aman. Pastikan teks tampil sebagai teks dan tidak dieksekusi.

## 9. Temuan Risiko dan Perbaikan Kode

Temuan berikut adalah hasil pemeriksaan implementasi kode dan perlu dikonfirmasi kembali saat pengujian browser:

| No. | Temuan/Risiko | Dampak | Prioritas | Perbaikan |
|---|---|---|---|---|
| 1 | Daftar artikel sebelumnya mengambil seluruh record sekaligus tanpa batas halaman | Pada data besar, respons dan render halaman dapat menjadi lebih berat | Sedang | Menggunakan LIMIT/OFFSET dan metadata pagination pada endpoint baru |
| 2 | Pencarian tanpa debounce dapat mengirim request berulang ketika pengguna mengetik cepat | Request berlebihan dan hasil lama berpotensi menimpa hasil terbaru | Sedang | Debounce 350 ms dan AbortController |
| 3 | Parameter jumlah data dan pengurutan dari browser tidak boleh dipercaya | Nilai parameter tidak valid atau input bebas berisiko memengaruhi query | Tinggi | Validasi per_page dan whitelist sort di server; prepared statement untuk nilai pencarian, LIMIT, OFFSET |

**Perbaikan yang diterapkan:** halaman daftar artikel diganti menjadi Fetch/AJAX dengan pagination server-side. Verifikasi ulang melalui AJ-01–AJ-08 dan Network setelah project dijalankan.

## 10. Audit Performa Sebelum dan Sesudah

Lakukan pengukuran pada minimal dua halaman, misalnya halaman login dan daftar artikel. Gunakan perangkat, browser, jaringan, dan kondisi cache yang sama. Untuk perbandingan sebelum-sesudah, catat angka sebelum optimasi dari versi Praktikum 12, lalu angka sesudah optimasi dari versi Praktikum 13.

| Indikator | Halaman login (sebelum) | Halaman login (sesudah) | Daftar artikel (sebelum) | Daftar artikel (sesudah) |
|---|---|---|---|---|
| Jumlah request | Isi hasil ukur | Isi hasil ukur | Isi hasil ukur | Isi hasil ukur |
| Transferred size | Isi hasil ukur | Isi hasil ukur | Isi hasil ukur | Isi hasil ukur |
| Resource terbesar | Isi hasil ukur | Isi hasil ukur | Isi hasil ukur | Isi hasil ukur |
| Request paling lambat | Isi hasil ukur | Isi hasil ukur | Isi hasil ukur | Isi hasil ukur |
| Lighthouse Performance | Isi hasil audit | Isi hasil audit | Isi hasil audit | Isi hasil audit |
| Temuan utama | Isi hasil audit | Isi hasil audit | Isi hasil audit | Isi hasil audit |

**Cara ukur:** buka DevTools → Network → reload halaman → catat request, transferred size, resource terbesar, dan request terlama. Jika tersedia, jalankan Lighthouse kategori Performance. Jangan mengisi angka perkiraan sebagai hasil pengukuran.

## 11. Evaluasi Usability (Minimal 3 Responden)

Minta minimal tiga responden menjalankan lima tugas tanpa arahan langkah demi langkah. Gunakan kode R1, R2, dan R3; jangan mencantumkan nama atau data pribadi responden.

| Responden | Tugas | Berhasil? | Waktu (detik) | Kesalahan/Komentar |
|---|---|---|---|---|
| R1 | U-01 sampai U-05 | Isi setelah observasi | Isi setelah observasi | Isi setelah observasi |
| R2 | U-01 sampai U-05 | Isi setelah observasi | Isi setelah observasi | Isi setelah observasi |
| R3 | U-01 sampai U-05 | Isi setelah observasi | Isi setelah observasi | Isi setelah observasi |

Skenario tugas:
- U-01: Login menggunakan akun uji.
- U-02: Temukan menu daftar artikel.
- U-03: Tambahkan artikel contoh melalui form.
- U-04: Ubah artikel yang baru dibuat.
- U-05: Logout dari aplikasi.

Setelah tugas, minta setiap responden memberi nilai 1–5 untuk enam pernyataan: navigasi mudah dipahami; label menu/tombol jelas; form mudah diisi; tugas dapat diselesaikan tanpa banyak bantuan; tampilan konsisten; dan nyaman digunakan. Hitung rata-rata dari jawaban yang benar-benar dikumpulkan. Instrumen ini adalah evaluasi kelas sederhana, bukan SUS standar.

## 12. Bukti Screenshot yang Harus Ditambahkan

Simpan bukti Praktikum 13 di folder `images/`. Screenshot di bawah ini harus diambil dari aplikasi yang benar-benar dijalankan di komputer praktikan; file contoh belum dibuat karena hasilnya harus berasal dari browser dan pengukuran lokal.

| Nama file yang disarankan | Bukti |
|---|---|
| `p13-aj01-halaman-pertama.png` | Daftar artikel halaman pertama |
| `p13-aj02-halaman-berikutnya.png` | Daftar artikel halaman berikutnya |
| `p13-aj04-pencarian-cocok.png` | Hasil pencarian yang cocok |
| `p13-aj05-pencarian-kosong.png` | Pencarian yang tidak menghasilkan data |
| `p13-network-fetch-json.png` | Network menampilkan request Fetch dan response JSON |
| `p13-aj06-reset-halaman.png` | Kata kunci berubah dan halaman kembali ke 1 |
| `p13-aj08-request-gagal.png` | Pesan saat request gagal |
| `p13-console.png` | Console setelah pengujian |
| `p13-audit-sebelum.png` | Audit performa sebelum optimasi |
| `p13-audit-sesudah.png` | Audit performa sesudah optimasi |
| `p13-usability-responden.png` | Dokumentasi pengujian responden tanpa data pribadi |

## 13. Kesimpulan

Bagian Praktikum 13 pada project ini menambahkan pencarian artikel dan pagination berbasis AJAX serta validasi parameter di sisi server. Kesimpulan akhir tentang kualitas aplikasi, status test case, perubahan performa, dan usability harus ditulis setelah seluruh pengujian serta pengukuran di atas selesai dilakukan. Hindari menyatakan seluruh pengujian berhasil sebelum bukti aktual tersedia.
