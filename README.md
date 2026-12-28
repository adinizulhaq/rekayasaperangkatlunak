# 📚 Sistem Manajemen Peminjaman Buku Perpustakaan Berbasis Website

![Framework](https://img.shields.io/badge/Framework-Laravel-FF2D20?style=flat&logo=laravel&logoColor=white)
![Language](https://img.shields.io/badge/Language-PHP-777BB4?style=flat&logo=php&logoColor=white)
![Frontend](https://img.shields.io/badge/Frontend-Blade%20%7C%20Vite-646CFF?style=flat&logo=vite&logoColor=white)
![Database](https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-4479A1?style=flat&logo=mysql&logoColor=white)

Dokumentasi analisis kebutuhan, perancangan sistem, desain antarmuka, laporan pengujian, serta implementasi aplikasi web **Sistem Manajemen Peminjaman Buku Perpustakaan** untuk mata kuliah *Rekayasa Perangkat Lunak*.

---

## ✨ Ringkasan Proyek

Aplikasi ini dirancang untuk mempermudah pengelolaan perpustakaan berbasis web secara terpusat—mulai dari pendataan koleksi buku dan anggota, hingga pencatatan transaksi peminjaman dan pengembalian buku.

## 🚀 Fitur Utama

- **📖 Katalog & Data Buku** — Pengelolaan informasi buku, ketersediaan stok, dan pencarian koleksi.
- **👥 Manajemen Anggota & Akses** — Pengaturan akun pengguna/anggota serta alur autentikasi sistem.
- **🔄 Sirkulasi Peminjaman & Pengembalian** — Pencatatan transaksi peminjaman, batas waktu, dan pengembalian buku.

## 🗂️ Navigasi Repository

| Direktori | Peran dalam Proyek |
| :--- | :--- |
| `SRS/` | Dokumen *Software Requirements Specification* & analisis kebutuhan |
| `UML/` | Pemodelan sistem (*Use Case*, *Activity*, *Sequence*, *Class Diagram*, dll.) |
| `UI UX/` | Rancangan antarmuka, tautan desain Figma, alur pengguna, dan aset UI/UX |
| `Testing/` | Laporan pengujian sistem (*Black Box* & *White Box Testing*) |
| `Website/perpustakaan/` | Implementasi aplikasi web berbasis Laravel |

## 🛠️ Stack & Teknologi

- **Backend:** Laravel (PHP)
- **Frontend:** Blade Template, CSS/JS, Vite
- **Database:** MySQL / MariaDB

---

## 💻 Panduan Instalasi Lokal (Development)

Ikuti langkah-langkah berikut untuk menjalankan dan mengembangkan proyek ini di laptop Anda.

### Prasyarat
Pastikan perangkat berikut sudah terinstal di komputer Anda:
- [PHP](https://www.php.net/) (disarankan versi 8.1+ sesuai versi Laravel)
- [Composer](https://getcomposer.org/)
- [Node.js & NPM](https://nodejs.org/) (untuk Vite & aset frontend)
- [MySQL / MariaDB](https://www.mysql.com/) (bisa menggunakan XAMPP, Laragon, atau Docker)
- [Git](https://git-scm.com/)

### Langkah Instalasi

1. **Clone repositori**
   ```bash
   git clone [https://github.com/adinizulhaq/rekayasaperangkatlunak.git](https://github.com/adinizulhaq/rekayasaperangkatlunak.git)
   ```

2. **Masuk ke direktori aplikasi Laravel**
   ```bash
   cd rekayasaperangkatlunak/Website/perpustakaan
   ```

3. **Instal dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

4. **Salin file environment & generate Application Key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Di Windows PowerShell, jika perintah `cp` tidak dikenali, gunakan `copy .env.example .env`)*

5. **Konfigurasi database**
   - Buat database baru di MySQL/MariaDB (misalnya bernama `perpustakaan`).
   - Buka file `.env`, lalu sesuaikan pengaturan database berikut:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=perpustakaan
     DB_USERNAME=root
     DB_PASSWORD=
     ```

6. **Jalankan migrasi (dan seeder jika tersedia)**
   ```bash
   php artisan migrate
   # Jika terdapat data dummy/awal di DatabaseSeeder:
   # php artisan migrate --seed
   ```

7. **Jalankan server pengembangan**
   Buka dua terminal di dalam folder `Website/perpustakaan`:
   - Terminal 1 (Vite untuk CSS/JS):
     ```bash
     npm run dev
     ```
   - Terminal 2 (Server Laravel):
     ```bash
     php artisan serve
     ```

8. **Akses aplikasi**
   Buka browser dan kunjungi `http://127.0.0.1:8000`.

---

*Proyek akademik mata kuliah Rekayasa Perangkat Lunak.*
