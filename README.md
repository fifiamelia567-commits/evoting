# E-VOTING SEKOLAH

## Aplikasi Pemilihan Ketua Organisasi Berbasis Web dan RFID

Aplikasi E-Voting Sekolah merupakan sistem pemilihan ketua organisasi berbasis web yang dibuat menggunakan PHP dan MySQL. Aplikasi ini digunakan untuk mempermudah proses pemilihan secara digital dengan menyediakan login menggunakan token dan kartu RFID.

Sistem dilengkapi dengan pengelolaan kandidat, pengelolaan data pemilih, pendaftaran RFID, bilik suara digital, pencegahan double voting, dashboard administrator, serta quick count hasil pemilihan.

---

## IDENTITAS PROJECT

| Keterangan         | Detail                                                                |
| ------------------ | --------------------------------------------------------------------- |
| Nama Aplikasi      | E-Voting Sekolah                                                      |
| Studi Kasus        | Pemilihan Ketua Organisasi                                            |
| Nama Database      | `evoting_db`                                                          |
| Bahasa Pemrograman | PHP                                                                   |
| Database           | MySQL / MariaDB                                                       |
| Frontend           | HTML, CSS, JavaScript                                                 |
| Framework CSS      | Bootstrap tidak digunakan pada tampilan utama; menggunakan CSS khusus |
| Server Lokal       | XAMPP                                                                 |
| Editor             | Visual Studio Code                                                    |
| Kelas              | XII RPL 1                                                             |
| Nama Pembuat       | Fifi Amelia                                                           |
| Tahun              | 2026                                                                  |

---

## TUJUAN APLIKASI

1. Membuat sistem pemilihan ketua organisasi secara digital.
2. Mempermudah proses login pemilih menggunakan token dan RFID.
3. Mengelola data kandidat dan pemilih.
4. Membuat token unik untuk setiap siswa.
5. Mendaftarkan UID RFID ke database.
6. Mencegah pemilih memberikan suara lebih dari satu kali.
7. Menampilkan statistik partisipasi pemilih.
8. Menampilkan hasil pemilihan melalui quick count dan grafik.

---

## FITUR APLIKASI

### 1. Administrator

- Login administrator menggunakan username dan password.
- Dashboard statistik pemilihan.
- Manajemen data kandidat.
- Tambah, edit, dan hapus kandidat.
- Upload foto kandidat.
- Pengelolaan visi dan misi kandidat.
- Manajemen data pemilih.
- Pembuatan token unik secara otomatis.
- Pendaftaran UID RFID.
- Melihat status pemilih.
- Membuka dan menutup pemilihan.
- Melihat quick count setelah pemilihan ditutup.
- Melihat grafik hasil pemilihan.

### 2. Pemilih

- Login menggunakan token.
- Login menggunakan RFID.
- Melihat daftar kandidat.
- Melihat foto, nama, kelas, visi, dan misi kandidat.
- Memilih satu kandidat.
- Konfirmasi sebelum mengirim suara.
- Status hak pilih berubah setelah berhasil memilih.
- Logout setelah melakukan pemilihan.

### 3. Keamanan Sistem

- Password administrator menggunakan `password_hash()`.
- Password diperiksa menggunakan `password_verify()`.
- Menggunakan session PHP.
- Menggunakan prepared statement PDO.
- Menggunakan CSRF token pada formulir.
- Token pemilih dibuat secara unik.
- UID RFID memiliki UNIQUE constraint.
- Kolom `voter_id` pada tabel votes menggunakan UNIQUE constraint.
- Penyimpanan suara menggunakan transaksi database.
- Pemilih tidak dapat memberikan suara lebih dari satu kali.

---

## TEKNOLOGI YANG DIGUNAKAN

- PHP Native
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- PDO
- XAMPP
- Chart.js
- RFID Reader USB

---

## PERSYARATAN SISTEM

Sebelum menjalankan aplikasi, pastikan sudah tersedia:

1. XAMPP.
2. PHP.
3. MySQL atau MariaDB.
4. Web browser.
5. Visual Studio Code.
6. RFID Reader USB apabila ingin menggunakan kartu RFID secara langsung.

RFID Reader USB tipe keyboard-wedge dapat mengirimkan UID ke kolom input seperti mengetik menggunakan keyboard. Apabila perangkat belum tersedia, UID dapat dimasukkan secara manual untuk pengujian.

---

## STRUKTUR FOLDER

```text
evoting/
│
├── index.php
├── koneksi.php
├── buat_admin.php
├── login_admin.php
├── login_pemilih.php
├── login_rfid.php
├── logout.php
├── README.md
│
├── includes/
│   ├── functions.php
│   ├── auth.php
│   ├── header.php
│   └── footer.php
│
├── admin/
│   ├── dashboard.php
│   ├── kandidat.php
│   ├── pemilih.php
│   ├── buat_token.php
│   ├── daftar_rfid.php
│   ├── pengaturan.php
│   └── hasil.php
│
├── pemilih/
│   ├── kandidat.php
│   └── simpan_suara.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── app.js
│
└── uploads/
    └── kandidat/
```

---

## DATABASE

Nama database yang digunakan:

```sql
evoting_db
```

Database terdiri dari lima tabel utama:

| No. | Nama Tabel | Fungsi                                      |
| --- | ---------- | ------------------------------------------- |
| 1   | admins     | Menyimpan akun administrator                |
| 2   | candidates | Menyimpan data kandidat                     |
| 3   | voters     | Menyimpan data pemilih, token, dan UID RFID |
| 4   | votes      | Menyimpan hasil suara pemilih               |
| 5   | settings   | Menyimpan status pemilihan                  |

### Ketentuan Database

- Setiap kandidat memiliki nomor urut berbeda.
- Setiap pemilih memiliki token unik.
- UID RFID harus unik.
- Setiap pemilih hanya boleh memiliki satu suara.
- Kolom `voter_id` pada tabel `votes` harus UNIQUE.
- Status pemilih menggunakan nilai 0 dan 1.
- Status pemilihan menggunakan nilai `dibuka` dan `ditutup`.

---

## CARA INSTALASI

### 1. Menyiapkan Project

Salin folder `evoting` ke dalam direktori:

```text
C:\xampp\htdocs\
```

### 2. Menjalankan XAMPP

Buka XAMPP Control Panel, kemudian aktifkan:

- Apache
- MySQL

### 3. Membuat Database

Buka browser dan masuk ke:

```text
http://localhost/phpmyadmin
```

Buat database dengan nama:

```text
evoting_db
```

Kemudian pilih database tersebut dan jalankan SQL untuk membuat tabel admins, candidates, voters, votes, dan settings sesuai struktur database aplikasi.

### 4. Mengatur Koneksi Database

Buka file:

```text
koneksi.php
```

Pastikan konfigurasi database sesuai dengan XAMPP:

```php
$host = 'localhost';
$dbname = 'evoting_db';
$username = 'root';
$password = '';
```

Sesuaikan password apabila MySQL menggunakan password.

### 5. Membuat Akun Administrator

Buka halaman:

```text
http://localhost/evoting/buat_admin.php
```

Buat username dan password administrator.

Setelah akun berhasil dibuat, hapus file `buat_admin.php` untuk keamanan.

### 6. Menjalankan Aplikasi

Buka browser dan masukkan:

```text
http://localhost/evoting/
```

---

## HALAMAN APLIKASI

| Halaman              | URL                                              |
| -------------------- | ------------------------------------------------ |
| Halaman Utama        | `http://localhost/evoting/`                      |
| Login Admin          | `http://localhost/evoting/login_admin.php`       |
| Login Token          | `http://localhost/evoting/login_pemilih.php`     |
| Login RFID           | `http://localhost/evoting/login_rfid.php`        |
| Dashboard Admin      | `http://localhost/evoting/admin/dashboard.php`   |
| Data Kandidat        | `http://localhost/evoting/admin/kandidat.php`    |
| Data Pemilih         | `http://localhost/evoting/admin/pemilih.php`     |
| Pendaftaran RFID     | `http://localhost/evoting/admin/daftar_rfid.php` |
| Pengaturan Pemilihan | `http://localhost/evoting/admin/pengaturan.php`  |
| Quick Count          | `http://localhost/evoting/admin/hasil.php`       |

---

## ALUR PENGGUNAAN APLIKASI

### A. Administrator

1. Login menggunakan username dan password.
2. Masuk ke dashboard administrator.
3. Tambahkan minimal tiga kandidat.
4. Tambahkan data pemilih.
5. Buat token unik pemilih.
6. Daftarkan UID RFID setiap siswa.
7. Buka menu Pengaturan.
8. Klik Buka Pemilihan.

### B. Pemilih

1. Buka halaman utama aplikasi.
2. Pilih login menggunakan token atau RFID.
3. Masukkan token atau tempelkan kartu RFID.
4. Sistem memverifikasi identitas pemilih.
5. Pemilih masuk ke bilik suara digital.
6. Pilih satu kandidat.
7. Klik Konfirmasi Pilihan Saya.
8. Sistem menyimpan suara ke database.
9. Pemilih melakukan logout.

### C. Penutupan Pemilihan

1. Administrator login kembali.
2. Buka menu Pengaturan.
3. Klik Tutup Pemilihan.
4. Sistem menolak pengiriman suara baru.
5. Administrator membuka menu Quick Count.
6. Sistem menampilkan hasil pemilihan dan grafik suara.

---

## PENCEGAHAN DOUBLE VOTING

Aplikasi menggunakan beberapa mekanisme untuk mencegah satu siswa memberikan suara lebih dari satu kali.

1. Sistem memeriksa status pemilih sebelum mengizinkan login.
2. Sistem memeriksa apakah pemilih sudah memiliki suara.
3. Tabel `votes` menggunakan UNIQUE constraint pada `voter_id`.
4. Penyimpanan suara menggunakan transaksi database.
5. Sistem mengubah status pemilih menjadi sudah memilih setelah suara berhasil disimpan.
6. Token dan UID RFID terhubung dengan satu identitas pemilih yang sama.

Dengan demikian, siswa yang sudah memilih menggunakan token tidak dapat menggunakan RFID untuk memberikan suara kedua, begitu pula sebaliknya.

---

## PENGUJIAN APLIKASI

Berikut daftar pengujian yang harus dilakukan:

- [ ] Login admin berhasil.
- [ ] Data kandidat dapat ditambahkan.
- [ ] Data kandidat dapat diubah.
- [ ] Data kandidat dapat dihapus sesuai ketentuan.
- [ ] Data pemilih dapat ditambahkan.
- [ ] Token unik berhasil dibuat.
- [ ] UID RFID berhasil didaftarkan.
- [ ] Login menggunakan token berhasil.
- [ ] Login menggunakan RFID berhasil.
- [ ] UID yang tidak terdaftar ditolak.
- [ ] Pemilih dapat melihat daftar kandidat.
- [ ] Pemilih dapat memberikan satu suara.
- [ ] Suara berhasil tersimpan ke database.
- [ ] Pemilih tidak dapat memilih dua kali.
- [ ] Login ulang menggunakan token setelah memilih ditolak.
- [ ] Login ulang menggunakan RFID setelah memilih ditolak.
- [ ] Pemilihan dapat dibuka dan ditutup.
- [ ] Pemilih tidak dapat memilih ketika pemilihan ditutup.
- [ ] Quick count hanya dapat diakses setelah pemilihan ditutup.
- [ ] Grafik hasil pemilihan tampil dengan benar.

---

## CATATAN KEAMANAN

1. Gunakan password administrator yang kuat.
2. Jangan membagikan token pemilih kepada orang lain.
3. Jangan menghapus UNIQUE constraint pada tabel votes.
4. Lakukan backup database secara berkala.
5. Lindungi halaman administrator menggunakan session.
6. Jangan menampilkan UID RFID secara terbuka pada halaman hasil.
7. UID RFID sederhana dapat disalin pada sebagian jenis kartu, sehingga sistem pemilihan nyata memerlukan verifikasi keamanan tambahan.
8. Hapus file pembuatan admin setelah akun administrator dibuat.
9. Gunakan data pemilih percobaan saat melakukan pengujian.

---

## PENGEMBANG

**Nama:** Fifi Amelia
**Kelas:** XII RPL 1
**Program Keahlian:** Rekayasa Perangkat Lunak
**Sekolah:** SMK PGRI 2 Ponorogo
**Tahun:** 2026

## LISENSI

Project ini dibuat untuk keperluan pembelajaran dan Ujian Praktik ASAS Ganjil mata pelajaran Pemrograman Web kelas XII RPL 1.

---

**E-VOTING SEKOLAH**

*Satu Siswa = Satu Akun Pemilih = Satu Suara.*
