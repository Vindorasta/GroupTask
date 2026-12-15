# GroupTask

**GroupTask** adalah aplikasi web sederhana untuk membantu mahasiswa membagikan tugas proyek kelompok secara otomatis dan merata berdasarkan jumlah tugas yang diterima setiap anggota.

## Deskripsi

Dalam pengerjaan proyek kelompok, pembagian tugas secara manual terkadang membutuhkan waktu dan dapat menyebabkan pembagian pekerjaan yang tidak merata.

GroupTask hadir sebagai solusi sederhana dengan algoritma **Least-Loaded Assignment** untuk membagikan tugas kepada anggota yang memiliki jumlah tugas paling sedikit.

## Fitur Utama

### Tugas 1 — Pembagian Tugas Otomatis
- Membuat proyek kelompok.
- Menambahkan dan menghapus anggota kelompok.
- Menambahkan dan menghapus daftar tugas.
- Membagikan tugas secara otomatis menggunakan algoritma Least-Loaded Assignment.
- Menampilkan hasil pembagian tugas setiap anggota.
- Menyimpan data proyek, anggota, dan tugas ke database MySQL.
- Validasi input untuk menjaga konsistensi data.

### Pengembangan UTS — Manajemen Proyek
- Menampilkan riwayat proyek yang telah dibuat.
- Mengurutkan riwayat proyek dari yang terbaru.
- Menampilkan jumlah anggota dan tugas pada setiap proyek.
- Melihat detail proyek, termasuk daftar anggota dan tugas masing-masing.
- Menghapus proyek beserta seluruh anggota dan tugas terkait.
- Menggunakan konfirmasi sebelum penghapusan proyek.

## Teknologi

- PHP Native
- MySQL
- PDO
- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- Laragon
- InfinityFree (hosting)

## Algoritma Pembagian Tugas

GroupTask menggunakan algoritma **Least-Loaded Assignment**.

Cara kerjanya:
1. Setiap anggota dimulai dengan jumlah tugas nol.
2. Sistem membaca tugas satu per satu.
3. Sistem memilih anggota dengan jumlah tugas paling sedikit.
4. Tugas diberikan kepada anggota terpilih.
5. Jumlah tugas anggota tersebut ditambah satu.
6. Proses berulang sampai seluruh tugas dibagikan.

Jika terdapat beberapa anggota dengan jumlah tugas paling sedikit yang sama, sistem memilih anggota berdasarkan urutan input paling awal.

## Batasan Aplikasi

- Minimal 1 anggota dan maksimal 20 anggota dalam satu proyek.
- Minimal 1 tugas dan maksimal 100 tugas dalam satu proyek.
- Pembagian didasarkan pada jumlah tugas, bukan tingkat kesulitan atau estimasi durasi pengerjaan.
- Aplikasi belum menggunakan sistem login atau autentikasi.
- Data proyek pada website hosting dapat diakses dan dikelola oleh pengunjung. Website ini ditujukan untuk demonstrasi tugas, bukan penyimpanan data privat.

## Keamanan dan Validasi

Beberapa mekanisme yang diterapkan:
- Validasi input pada sisi backend menggunakan PHP.
- Prepared statements PDO untuk query database.
- Output escaping menggunakan `htmlspecialchars()` untuk mengurangi risiko XSS.
- Pembatasan metode HTTP pada proses penghapusan proyek.
- Validasi ID proyek.
- CSRF token untuk melindungi proses penghapusan proyek.
- Database transaction pada proses penyimpanan proyek.

## Struktur Database

Database terdiri dari tiga tabel:

- `projects`: menyimpan informasi proyek.
- `members`: menyimpan anggota setiap proyek.
- `tasks`: menyimpan tugas dan anggota penerimanya.

Relasi antartabel menggunakan foreign key dengan mekanisme `ON DELETE CASCADE`, sehingga penghapusan proyek juga menghapus anggota dan tugas yang terkait.

## Pengujian

Pengujian dilakukan untuk memastikan fitur aplikasi berjalan sesuai kebutuhan.

### Functional Testing

Pengujian fungsional mencakup:
- Pembuatan proyek.
- Pembagian tugas otomatis.
- Penyimpanan data ke database.
- Penampilan riwayat proyek.
- Penampilan detail proyek.
- Penghapusan proyek beserta data terkait.
- Penanganan ID proyek tidak valid.
- Penolakan permintaan penghapusan melalui metode GET.
- Penolakan token CSRF yang tidak valid.

### Boundary Value Analysis (BVA)

Pengujian BVA dilakukan pada batas jumlah anggota dan jumlah tugas.

**Pengujian jumlah anggota**

| Jumlah | Expected Result | Hasil |
|---:|---|---|
| 0 | REJECT | PASS |
| 1 | ACCEPT | PASS |
| 2 | ACCEPT | PASS |
| 19 | ACCEPT | PASS |
| 20 | ACCEPT | PASS |
| 21 | REJECT | PASS |

**Pengujian jumlah tugas**

| Jumlah | Expected Result | Hasil |
|---:|---|---|
| 0 | REJECT | PASS |
| 1 | ACCEPT | PASS |
| 2 | ACCEPT | PASS |
| 99 | ACCEPT | PASS |
| 100 | ACCEPT | PASS |
| 101 | REJECT | PASS |

**Rekapitulasi BVA:**
- Total test case: 12.
- Total PASS: 12.
- Total FAIL: 0.

## Deployment

Aplikasi telah dideploy menggunakan InfinityFree.

**Alamat aplikasi:**
http://grouptask.infinityfree.me/

Pengujian pada hosting mencakup pembuatan proyek, pembagian tugas, penampilan riwayat, penampilan detail, dan penghapusan proyek.

## Cara Menjalankan Aplikasi Secara Lokal

1. Install dan jalankan Laragon.
2. Aktifkan Apache dan MySQL.
3. Salin folder `GroupTask` ke direktori `C:\laragon\www\`.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Import file `database.sql` untuk membuat database dan tabel.
6. Salin file `config/database.example.php` menjadi `config/database.php`.
7. Sesuaikan konfigurasi koneksi database pada `config/database.php` dengan lingkungan lokal.
8. Buka aplikasi melalui `http://localhost/GroupTask/`.

## Pengembang

Proyek ini dikembangkan sebagai bagian dari tugas mata kuliah **Implementasi dan Pengujian Perangkat Lunak (IPPL)**.

---

**GroupTask — Group Project Made Simple.**