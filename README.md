# DASHBOARD OPS 
### Sistem Operasional dan Administrasi Sekolah

OPS SMA Plus Al Aqsha merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan agenda kerja, kalender kegiatan, dan administrasi operasional sekolah secara terpusat.

Aplikasi ini dirancang untuk mendukung efektivitas kerja administrasi sekolah, mempermudah pemantauan kegiatan, serta membantu pengelolaan tugas dan program sekolah secara sistematis.

---

## Fitur Aplikasi

### 1. Dashboard
- Ringkasan agenda dan kegiatan sekolah.
- Informasi agenda hari ini.
- Pemantauan tugas yang belum selesai.
- Daftar agenda terbaru dan kegiatan mendatang.

### 2. Agenda Kerja
- Tambah agenda dan tugas administrasi.
- Edit informasi agenda.
- Hapus agenda.
- Penentuan kategori dan prioritas.
- Pengaturan tanggal mulai dan deadline.
- Pemantauan status pekerjaan.
- Fitur penyelesaian agenda.

### 3. Kalender Kegiatan
- Tampilan agenda berdasarkan kalender bulanan.
- Integrasi agenda dengan database.
- Agenda ditampilkan berdasarkan tanggal kegiatan.
- Mempermudah pemantauan jadwal operasional sekolah.

---

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| Laravel 12 | Framework aplikasi web |
| PHP 8.3 | Bahasa pemrograman backend |
| MySQL 8 | Database |
| Blade | Template engine Laravel |
| HTML & CSS | Struktur dan tampilan antarmuka |
| JavaScript | Interaktivitas aplikasi |
| Git & GitHub | Version control dan repositori kode |

---

## Instalasi Lokal

### Persyaratan
- PHP 8.3 atau versi kompatibel dengan Laravel 12
- Composer
- MySQL
- Node.js dan NPM
- Git

### Langkah Instalasi

Clone repository:

```bash
git clone https://github.com/Nizzami/ops-sma-al-aqsha.git
```

Masuk ke direktori project:

```bash
cd ops-sma-al-aqsha
```

Install dependensi PHP:

```bash
composer install
```

Install dependensi frontend:

```bash
npm install
```

Salin konfigurasi environment:

```bash
copy .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ops_sma_al_aqsha
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi database:

```bash
php artisan migrate
```

Jalankan aplikasi:

```bash
php artisan serve
```

Akses melalui browser:

```text
http://127.0.0.1:8000
```

---

## Status Pengembangan

**Versi:** 0.1.0  
**Status:** Tahap Pengembangan Awal

Modul yang telah dikembangkan:
- Dashboard
- Agenda Kerja
- Kalender Kegiatan

Pengembangan selanjutnya direncanakan mencakup perluasan modul administrasi sekolah, pengelolaan data, dokumentasi, serta pelaporan operasional.

---

## Pengembang

**Nizzami Ramdhan Arraudy**

GitHub: [@Nizzami](https://github.com/Nizzami)

---

© 2026 OPS SMA Plus Al Aqsha. All rights reserved.
