# 🌐 Aplikasi Web Perpustakaan

[![Framework](https://img.shields.io/badge/Framework-Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white)](#)
[![Language](https://img.shields.io/badge/Language-PHP-777BB4?style=flat-square&logo=php&logoColor=white)](#)
[![Frontend](https://img.shields.io/badge/Frontend-Blade%20%26%20Vite-646CFF?style=flat-square&logo=vite&logoColor=white)](#)
[![Database](https://img.shields.io/badge/Database-MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)](#)

> Modul implementasi aplikasi web berbasis **Laravel** untuk **Sistem Manajemen Peminjaman Buku Perpustakaan** (bagian dari repository `rekayasaperangkatlunak`).

---

## 📁 Struktur Folder Aplikasi

```text
perpustakaan/
├── app/              # Logika aplikasi, Model, Controller, dan Middleware
├── bootstrap/        # Inisialisasi aplikasi dan cache bootstrap
├── config/           # File konfigurasi aplikasi
├── database/         # Migration, Seeder, dan Factory database
├── public/           # Entry point publik (index.php) dan aset statis
├── resources/        # View Blade, aset CSS/JS, dan bahasa
├── routes/           # Definisi rute web dan API
└── storage/          # Log, cache, sesi, dan file yang diunggah
