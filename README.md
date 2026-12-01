# Sistem Informasi Perpustakaan

Aplikasi web untuk mengelola koleksi buku, anggota, dan peminjaman perpustakaan.
Dibuat sebagai **Tugas Rancang Akhir Semester (TRAS) Pemrograman Web – Kelas F (Tema F1)**.

Dibangun dengan **Laravel 12**, **MySQL/MariaDB**, **Blade**, dan **Bootstrap 5**.

---

## Fitur

- Login dan logout petugas/admin, halaman pengelolaan dilindungi login
- CRUD kategori buku, buku, dan anggota
- Pencatatan peminjaman dan pengembalian (stok buku otomatis berubah)
- Status buku: Tersedia / Habis
- Pencarian dan filter (buku, anggota, peminjaman)
- Dashboard ringkasan (jumlah buku, anggota, peminjaman, dll.)
- Laporan peminjaman dalam bentuk PDF
- Validasi form dengan pesan kesalahan yang jelas
- Tampilan responsif (desktop dan ponsel)

---

## Kebutuhan Sistem

Pastikan sudah terpasang di komputer:

| Kebutuhan | Versi |
|---|---|
| PHP | 8.2 atau lebih baru |
| Composer | 2.x |
| MySQL / MariaDB | MySQL 8 / MariaDB 10.4 atau lebih baru |
| Git | terbaru |
| Koneksi internet | dibutuhkan agar Bootstrap (CDN) tampil |

> Cara paling mudah di Windows: pasang **Laragon** atau **XAMPP**. Keduanya sudah berisi PHP dan MySQL.
> Ekstensi PHP yang dibutuhkan (`mbstring`, `openssl`, `pdo_mysql`, `gd`, `fileinfo`, `xml`) biasanya sudah aktif.

---

## Langkah Instalasi

### 1. Clone repository

```bash
git clone https://github.com/Seroja01/TR-PW-F
cd TR-PW-F
```

> Ganti `USERNAME/NAMA-REPO` dengan alamat repository GitHub kamu.

### 2. Pasang dependensi PHP

```bash
composer install && composer update
```

### 3. Salin file environment

Windows (CMD):
```bash
copy .env.example .env
```

Linux / macOS / Git Bash:
```bash
cp .env.example .env
```

### 4. Buat application key

```bash
php artisan key:generate
```

### 5. Buat database kosong

Nyalakan MySQL (lewat Laragon/XAMPP), lalu buat database baru bernama `perpustakaan`.

Lewat phpMyAdmin: **New** → nama database `perpustakaan` → **Create**.

Atau lewat terminal MySQL:
```sql
CREATE DATABASE db_perpustakaan;
```

### 6. Atur koneksi database di file `.env`

Buka file `.env`, cari bagian database, lalu ubah menjadi:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan
DB_USERNAME=root
DB_PASSWORD=
```

> Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan MySQL di komputermu.
> Bawaan Laragon/XAMPP: username `root`, password kosong.
> Hapus tanda `#` di depan baris `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` jika masih ada.

### 7. Jalankan migration dan seeder

```bash
php artisan migrate --seed
```

Perintah ini akan:
1. membuat semua tabel (migration),
2. mengisi akun admin, 5 kategori, 12 buku, 8 anggota fiktif, dan 10 data peminjaman contoh (seeder).

Kalau ingin mengulang dari nol (menghapus semua data lalu mengisi ulang):

```bash
php artisan migrate:fresh --seed
```

### 8. Jalankan aplikasi

```bash
php artisan serve
```

Buka browser: **http://127.0.0.1:8000**

---

## Akun Login

| Email | Password |
|---|---|
| `admin@perpustakaan.com` | `admin12345` |
| `admin@gmail.com` | `12345678` |

---

## Cara Menggunakan

1. Login memakai akun admin di atas.
2. **Dashboard** menampilkan ringkasan data perpustakaan.
3. Menu **Kategori**, **Buku**, dan **Anggota** untuk mengelola data (tambah, lihat, ubah, hapus, cari).
4. Menu **Peminjaman** untuk mencatat peminjaman dan menekan tombol **Kembalikan** saat buku dikembalikan.
5. Menu **Laporan** untuk melihat dan mengunduh laporan peminjaman dalam PDF.
6. Klik **Logout** untuk keluar.

---

## Masalah yang Sering Terjadi

| Masalah | Solusi |
|---|---|
| `could not find driver` | Aktifkan ekstensi `pdo_mysql` di `php.ini`, lalu restart server. Pastikan `DB_CONNECTION=mysql` di `.env`. |
| `Access denied for user` | `DB_USERNAME` atau `DB_PASSWORD` di `.env` salah. |
| `Unknown database 'perpustakaan'` | Database belum dibuat. Ulangi langkah 5. |
| `No application encryption key has been specified` | Jalankan `php artisan key:generate`. |
| Tampilan berantakan / tanpa warna | Cek koneksi internet (Bootstrap dimuat dari CDN). |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan config:clear`. |
| Perubahan tampilan tidak muncul | Jalankan `php artisan view:clear`, lalu `Ctrl + F5` di browser. |

---

## Struktur Singkat Proyek

```
app/Http/Controllers/   -> logika aplikasi (Auth, Book, Member, Loan, Report, dll.)
app/Models/             -> model dan relasi database
database/migrations/    -> struktur tabel
database/seeders/       -> data contoh (admin, buku, anggota, peminjaman)
resources/views/        -> tampilan Blade
routes/web.php          -> daftar route
```

---

## Anggota Kelompok

| No | Nama | NIM | Tugas |
|---|---|---|---|
| 1 | Arga Wira Satriaji | 672025041 | Database, relasi, model, login/logout, layout Bootstrap |
| 2 | Thomas Aditya Ardana Putra | 672025085 | CRUD data master, validasi form |
| 3 | ⁠Muhammad Ridwan Andriyanto | 672025134 | CRUD transaksi peminjaman, status, pencarian/filter |
| 4 | Kleantha Zera Lahope | 672025214 | Dashboard, laporan PDF, pengujian, dokumentasi |

---

