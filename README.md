# Sistem Bank Sampah Guyub Rukun

Sistem Bank Sampah Guyub Rukun adalah platform berbasis web untuk melayani pengelolaan bank sampah desa secara transparan, efisien, dan modern. Warga dapat melihat buku tabungan digital secara langsung, melacak riwayat transaksi secara realtime, mengunduh bukti tabungan PDF, dan administrator desa dapat mencatat setoran/penarikan, mengelola akun warga, mengubah harga sampah secara instan, serta mengelola informasi profil desa secara dinamis.

![Tampilan Sistem](public/assets/img/sc1.webp)

---

## Fitur Utama

### Sisi Warga (Landing Page & Dashboard Warga)
- Desain Minimalis Tradisional: Tampilan yang rapi, modern, dengan perpaduan warna bumi (earthy tones), hijau hutan (forest green), krem, serta tipografi serif-sans (Lora dan Inter).
- Buku Tabungan Digital Warga: Halaman khusus warga untuk memantau sisa saldo tabungan aktif, total sampah yang disetor dalam kilogram, total dana yang dicairkan, dan tabel mutasi lengkap.
- Cetak PDF (DOMPDF): Warga dapat mengunduh salinan resmi dari Buku Tabungan mereka dalam bentuk dokumen PDF dengan sekali klik.
- Daftar Harga Sampah Realtime: Menampilkan kategori sampah beserta harga beli per kilogram terupdate yang berlaku saat ini.

### Sisi Admin (Dashboard dan Control Panel)
- Dashboard Statistik: Ringkasan total warga terdaftar, total saldo tabungan terhimpun, dan total berat sampah terkumpul dari seluruh warga.
- Catat Transaksi (Full AJAX): Input setoran sampah (menghitung nominal otomatis berdasarkan berat dan kategori harga) dan pencatatan penarikan tunai warga instan tanpa memuat ulang halaman.
- Rollback Transaksi (Full AJAX): Menghapus transaksi dan otomatis menyesuaikan atau mengembalikan saldo tabungan warga secara langsung.
- Kelola Akun Warga (Full AJAX): Pendaftaran, pengubahan biodata, dan penghapusan akun warga secara langsung. Password warga digenerate otomatis menggunakan kombinasi nama depan (huruf kecil) dan tanggal lahir.
- Kelola Harga Sampah (Full AJAX): Penambahan kategori sampah, pengubahan harga per kg, dan penghapusan kategori secara instan.
- Pengaturan Informasi Desa (Full AJAX): Form dinamis untuk mengelola nama desa, kecamatan/kabupaten, slogan, alamat kantor, no. telp, dan email desa.

---

## Stack Teknologi

- Backend: Laravel 13
- Database: MySQL (Eloquent ORM)
- PHP Version: PHP 8.3
- Frontend: Blade Templating, Bootstrap 5, Bootstrap Icons, Google Fonts (Lora dan Inter)
- PDF Engine: Barryvdh Laravel Dompdf
- Asynchronous Operations: JavaScript Fetch API (AJAX)

---

## Panduan Instalasi dan Penggunaan

### 1. Klon dan Setup Environment
Pastikan Anda memiliki PHP (>= 8.3) dan Composer terpasang di sistem.

```bash
# Klon repositori
git clone https://github.com/danendra-nr/sistem-bank-sampah
cd sistem-bank-sampah

# Pasang dependensi
composer install

# Salin konfigurasi env
cp .env.example .env
```

Buka berkas `.env` yang baru disalin, cari bagian koneksi database dan sesuaikan nilainya (misal, buat database di MySQL bernama `db_sistem_bank_sampah` lalu ubah kolom `DB_DATABASE=db_` menjadi nama database tersebut):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sistem_bank_sampah
DB_USERNAME=root
DB_PASSWORD=
```

Setelah itu, buat application key:

```bash
# Generate Key aplikasi
php artisan key:generate
```

### 2. Migrasi dan Seeder Database
Menjalankan migrasi tabel users, settings, waste_categories, dan transactions sekaligus mengisi data pengujian awal.

```bash
# Jalankan migrasi dan seeder
php artisan migrate:fresh --seed
```

### 3. Menjalankan Server Lokal
```bash
php artisan serve
```
Aplikasi dapat diakses di http://127.0.0.1:8000/.

---

## Kredensial Akses Pengujian

### 1. Portal Admin
Masuk ke portal administrator desa (http://127.0.0.1:8000/login):
- Email / Username: admin@banksampah.desa atau admin
- Password: admin123

### 2. Portal Warga (Nasabah)
Masuk menggunakan NIK warga (http://127.0.0.1:8000/login):
- Username / NIK: 1234567890123456
- Password: budi12051994 (Nama depan: budi, Tanggal Lahir: 12 Mei 1994)
