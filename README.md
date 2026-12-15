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

Pengujian Boundary Value Analysis dilakukan untuk memeriksa validasi batas jumlah anggota dalam satu proyek.

**Aturan batas:**
- Jumlah anggota minimum: 1 orang.
- Jumlah anggota maksimum: 20 orang.
- Nilai pengujian berfokus pada batas maksimum, yaitu 20 anggota.

**Pengujian BVA melalui antarmuka aplikasi (UI)**

Pengujian dilakukan dengan memasukkan jumlah anggota melalui formulir aplikasi. Isian tugas dibuat tetap sama, yaitu satu tugas bernama `Pengujian sistem`.

| Test Case | Jumlah Anggota | Expected Result | Actual Result | Status |
|---|---:|---|---|---|
| BVA-01 | 19 | ACCEPT | ACCEPT | PASS |
| BVA-02 | 20 | ACCEPT | ACCEPT | PASS |
| BVA-03 | 21 | REJECT | REJECT | PASS |

Pada pengujian 21 anggota, satu input tambahan dimasukkan melalui Chrome DevTools untuk menguji validasi backend di luar pembatasan tombol tambah anggota pada frontend.

**Bukti pengujian UI:**
- `Bukti_UTS/13-bva-19-anggota.png`
- `Bukti_UTS/14-bva-20-anggota.png`
- `Bukti_UTS/15-bva-21-anggota.png`

**Pengujian tambahan melalui CLI**

Selain pengujian UI, dilakukan pengujian tambahan terhadap batas jumlah anggota dan jumlah tugas menggunakan skrip pengujian PHP.

| Jenis Pengujian | Nilai yang Diuji | Total PASS | Total FAIL |
|---|---|---:|---:|
| Jumlah anggota | 0, 1, 2, 19, 20, 21 | 6 | 0 |
| Jumlah tugas | 0, 1, 2, 99, 100, 101 | 6 | 0 |

**Kesimpulan BVA:**

Ketiga kasus pengujian batas maksimum jumlah anggota melalui antarmuka aplikasi menghasilkan keluaran sesuai harapan. Pengujian tambahan melalui CLI juga menunjukkan bahwa validasi batas jumlah anggota dan tugas berjalan sesuai aturan yang ditetapkan.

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