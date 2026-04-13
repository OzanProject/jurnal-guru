# Jurnal Guru Digital - Sistem Manajemen KBM & Absensi Modern

[![Laravel Version](https://img.shields.io/badge/Laravel-v13.0-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-v8.3-777BB4?style=for-the-badge&logo=php)](https://php.net)
[![Developed By](https://img.shields.io/badge/Developed%20By-Ozan%20Project-blue?style=for-the-badge)](https://ozanproject.site)

**Jurnal Guru Digital** adalah solusi manajemen Kegiatan Belajar Mengajar (KBM) yang dirancang untuk mempermudah guru dalam mendokumentasikan jurnal harian dan mengelola absensi siswa secara real-time. Dengan antarmuka yang modern, responsif, dan kaya fitur, aplikasi ini menjadi jembatan informasi antara Guru, Kepala Sekolah, dan Administrator.

---

## 🚀 Fitur Unggulan

### 🏫 Manajemen Multi-Role
- **SuperAdmin (Operator)**: Manajemen data master (Guru, Pelajaran, Kelas, Jadwal), konfigurasi sistem, dan verifikasi akun.
- **Kepala Sekolah**: Monitoring KBM Real-time, verifikasi jurnal harian, persetujuan revisi data, dan rekapitulasi absensi global.
- **Guru**: Pengisian jurnal digital, upload bukti otentik (foto), geo-tagging lokasi, absensi individu siswa, dan laporan bulanan.

### 📝 Smart Journaling & Documentation
- **Geo-Tagging**: Pencatatan lokasi otomatis saat guru mengisi jurnal untuk validasi kehadiran fisik.
- **Bukti Foto**: Upload dokumentasi kegiatan kelas langsung dari perangkat.
- **Edit Approval**: Sistem pengajuan edit jurnal yang telah terkunci melalui izin Kepala Sekolah dengan durasi 24 jam.

### 📊 Attendance & Reporting
- **Real-time Attendance**: Absensi individu (Hadir, Sakit, Izin, Alpha) yang terintegrasi dengan jurnal harian.
- **Export Power**: Cetak laporan jurnal dan rekap absensi dalam format **PDF** dan **Excel** berkualitas profesional.

### 🔐 Security & User Flow
- **Admin Verification**: Registrasi guru publik memerlukan aktivasi akun oleh Admin sebelum dapat masuk ke sistem.
- **Secure Auth**: Sistem login yang aman, reset password via OTP, dan proteksi session standar industri.

---

## 🛠️ Tech Stack

- **Backend**: [Laravel 13](https://laravel.com)
- **Frontend**: Blade Engine, [TailwindCSS](https://tailwindcss.com), [Alpine.js](https://alpinejs.dev)
- **Database**: MySQL / MariaDB
- **Reporting**: Barryvdh DomPDF & Maatwebsite Excel
- **Icons**: [Font Awesome 6 Pro](https://fontawesome.com)

---

## ⚙️ Instalasi Proyek

Ikuti langkah-langkah berikut untuk menjalankan proyek di lingkungan lokal Anda:

1. **Clone Repositori**:
   ```bash
   git clone https://github.com/OzanProject/jurnal-guru.git
   cd jurnal-guru
   ```

2. **Instal Dependensi**:
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Konfigurasi Environment**:
   Salin file `.env.example` menjadi `.env` dan sesuaikan pengaturan database Anda.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Migrasi & Seeder**:
   Siapkan database kosong, lalu jalankan perintah berikut:
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan Aplikasi**:
   ```bash
   php artisan serve
   ```
   Akses aplikasi di: `http://127.0.0.1:8000`

---

## 🔑 Akun Default (Testing)

| Role | Email | Password |
| :--- | :--- | :--- |
| **SuperAdmin** | `admin@sekolah.com` | `password` |
| **Kepala Sekolah** | `kepsek@sekolah.com` | `password` |
| **Guru** | `guru@sekolah.com` | `password` |

---

## 📸 Screenshots
Halaman Login
![alt text](image.png)
Dashboard Admin
![alt text](image-1.png)
Dashboard Guru
![alt text](image-2.png)
Dashboard Kepala Sekolah
![alt text](image-3.png)


## 🛡️ Lisensi & Hak Cipta

Proyek ini dikembangkan dan dikelola oleh **Ozan Project**. Seluruh hak cipta dilindungi.

- **Website**: [ozanproject.site](https://ozanproject.site)
- **Developer**: Ozan Project Development Team
