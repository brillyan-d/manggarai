# Panduan Menjalankan Project Hotel Manggarai

Project ini dikembangkan menggunakan Laravel 12, Tailwind CSS, dan MySQL/SQLite.

## 1. Persiapan Sistem
Pastikan Anda telah menginstall:
- PHP >= 8.2 (via XAMPP/Laragon)
- Composer
- Node.js & NPM

## 2. Instalasi & Setup

Buka terminal di folder project `C:\xampp\htdocs\HotelManggarai\HotelManggarai` dan jalankan perintah berikut:

1. **Install Dependencies PHP**:
   ```bash
   composer install
   ```

2. **Install Dependencies Frontend**:
   ```bash
   npm install
   ```

3. **Setup Environment**:
   - Jika file `.env` belum ada, copy dari example:
   ```bash
   cp .env.example .env
   ```
   - Generate Key:
   ```bash
   php artisan key:generate
   ```

4. **Setup Database**:
   - Secara default project menggunakan SQLite (tidak perlu setting MySQL manual).
   - Jika ingin menggunakan MySQL (phpMyAdmin), edit file `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=hotel_manggarai  <-- Buat database ini di phpMyAdmin
     DB_USERNAME=root
     DB_PASSWORD=
     ```
   - Jalankan Migrasi & Seeder (wajib untuk data awal):
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Build Assets**:
   ```bash
   npm run build
   ```

## 3. Menjalankan Aplikasi

Jalankan server lokal Laravel:
```bash
php artisan serve
```
Akses di browser: `http://localhost:8000`

## 4. Akun Login (Data Dummy)

**Admin**:
- Email: `admin@hotel.com`
- Password: `password`

**User Biasa**:
- Email: `user@hotel.com`
- Password: `password`

## 5. Fitur Tersedia

**Admin**:
- Dashboard Statistik
- Manajemen Kamar (CRUD)
- Manajemen Tipe Kamar (CRUD)
- Manajemen Booking (Update Status)

**User**:
- Lihat Daftar Kamar & Filter
- Detail Kamar
- Booking Kamar (Check-in/Check-out)
- Pembayaran Dummy
- Riwayat Booking
