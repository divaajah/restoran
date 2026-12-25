# Ikan Bakar Udin Dollar

Sistem manajemen restoran berbasis Laravel 11 dengan modul transaksi kasir, manajemen menu, analisis Apriori (association rules), laporan penjualan PDF, dan halaman profil pengguna.

## Fitur Utama

- Autentikasi multi-role (Admin, Manajer, Kasir)
- Dashboard ringkasan penjualan
- Manajemen menu & kategori
- Transaksi kasir dengan keranjang belanja
- Algoritma Apriori untuk rekomendasi paket menu
- Laporan penjualan & export PDF (DomPDF)
- Manajemen user (Admin)
- Profil pengguna + QR Code + unit usaha (many-to-many)

## Persyaratan

- PHP >= 8.2
- Composer
- MySQL
- Node.js >= 18 (disarankan v20 untuk Vite)
- Laragon (opsional, untuk development lokal)

## Cara Instalasi

1. **Clone / copy folder** `restoran` ke web server Anda (mis. `C:\laragon\www\restoran`)

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan `.env` jika perlu:
   ```
   DB_DATABASE=db_restoran
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Buat database** `db_restoran` di MySQL (phpMyAdmin atau HeidiSQL)

5. **Migrasi & seed data**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Symlink storage** (untuk upload foto menu)
   ```bash
   php artisan storage:link
   ```

7. **Install & build asset frontend**

   Windows (PowerShell) — jika `npm` tidak dikenali:
   ```powershell
   .\dev.ps1
   ```
   Atau untuk build production sekali:
   ```powershell
   .\build.ps1
   ```

   Linux/Mac:
   ```bash
   npm install
   npm run dev
   ```

8. **Jalankan server Laravel** (terminal terpisah)
   ```bash
   php artisan serve
   ```

9. **Buka aplikasi**
   - URL: http://localhost:8000/login
   - Atau: http://127.0.0.1:8000/login

## Akun Default (Seeder)

| Role    | Email                 | Password  |
|---------|-----------------------|-----------|
| Admin   | admin@restoran.com    | password  |
| Manajer | manajer@restoran.com  | password  |
| Kasir   | kasir@restoran.com    | password  |

## Struktur Modul

| Modul        | Akses              | Route utama        |
|--------------|--------------------|--------------------|
| Dashboard    | Semua role         | `/dashboard`       |
| Menu/Kategori| Admin              | `/menu`, `/kategori` |
| Transaksi    | Admin, Kasir       | `/transaksi`       |
| Apriori      | Admin, Manajer     | `/analisis`        |
| Laporan      | Admin, Manajer     | `/laporan`         |
| Users        | Admin              | `/users`           |
| Pengaturan   | Admin              | `/pengaturan`      |
| Profil       | Semua role         | `/profile`         |

## Teknologi

- Laravel 11
- MySQL (InnoDB)
- Tailwind CSS 3 + Vite
- Alpine.js, ApexCharts, SweetAlert2
- DomPDF (export laporan)

## Lisensi

Proyek ini untuk keperluan pembelajaran / skripsi.
