
# GroupTask

**GroupTask** adalah aplikasi web sederhana untuk membantu mahasiswa membagikan tugas proyek kelompok secara otomatis dan merata berdasarkan jumlah tugas yang diterima setiap anggota.

## Deskripsi

Dalam pengerjaan proyek kelompok, pembagian tugas secara manual terkadang membutuhkan waktu dan dapat menyebabkan pembagian pekerjaan yang tidak merata.

GroupTask hadir sebagai solusi sederhana dengan algoritma Least-Loaded Assignment untuk membagikan tugas kepada anggota yang memiliki jumlah tugas paling sedikit.

## Fitur Utama

- Membuat proyek kelompok.
- Menambahkan dan menghapus anggota kelompok.
- Menambahkan dan menghapus daftar tugas.
- Membagikan tugas secara otomatis.
- Menampilkan hasil pembagian tugas setiap anggota.
- Menyimpan data proyek, anggota, dan tugas ke database MySQL.
- Validasi input untuk menjaga konsistensi data.

## Teknologi

- PHP Native
- MySQL
- PDO
- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- Laragon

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

- Maksimal 20 anggota dalam satu proyek.
- Maksimal 100 tugas dalam satu proyek.
- Pembagian didasarkan pada jumlah tugas, bukan tingkat kesulitan atau estimasi durasi pengerjaan.
- Aplikasi tidak menggunakan sistem login atau autentikasi.

## Struktur Database

Database bernama `grouptask` terdiri dari tiga tabel:

- `projects`: menyimpan informasi proyek.
- `members`: menyimpan anggota setiap proyek.
- `tasks`: menyimpan tugas dan anggota penerimanya.

## Cara Menjalankan Aplikasi

1. Install dan jalankan Laragon.
2. Aktifkan Apache dan MySQL.
3. Salin folder `GroupTask` ke direktori `C:\laragon\www\`.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Import file `database.sql` untuk membuat database dan tabel.
6. Salin file `config/database.example.php` menjadi `config/database.php`.
7. Sesuaikan konfigurasi koneksi database pada `config/database.php` dengan lingkungan lokal.
8. Buka aplikasi melalui:
   `http://localhost/GroupTask/`

## Pengembang

Proyek ini dikembangkan sebagai bagian dari tugas mata kuliah IPPL.

---
**GroupTask — Group Project Made Simple.**
