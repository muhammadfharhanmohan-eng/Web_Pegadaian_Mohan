# Pegadaian Mohan — Laravel 13 (XAMPP Ready)

Struktur proyek mengikuti pola `moll-quiz` yang disesuaikan untuk **Pegadaian Mohan** (Manajemen Produk Gadai, Data Nasabah, dan Transaksi SBG).

## Cara Menjalankan di XAMPP
1. Ekstrak `pegadaian-mohan.zip` ke `C:\xampp\htdocs\pegadaian-mohan` (atau `/Applications/XAMPP/xamppfiles/htdocs/pegadaian-mohan`).
2. Buka **phpMyAdmin**, lalu import file `database.sql` (otomatis membuat database `pegadaian_mohan` beserta tabel dan data awal).
3. Salin `.env.example` menjadi `.env`, lalu sesuaikan `DB_DATABASE=pegadaian_mohan`, `DB_USERNAME=root`, `DB_PASSWORD=`.
4. Jalankan `composer install` dan `php artisan key:generate` di folder proyek (karena folder `vendor/` tidak disertakan di arsip agar ukuran ZIP ringkas).
5. Akses `http://localhost/pegadaian-mohan/public` dan login dengan:
   - Email: `admin@pegadaianmohan.id`
   - Password: `password123`
