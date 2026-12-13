# Monitoring WFH Komdigi Banjarmasin

Aplikasi berbasis web untuk memantau pelaksanaan Work From Home (WFH), efisiensi pegawai, serta penghematan sumber daya di lingkungan Balai Pelatihan SDM Komunikasi dan Digital Banjarmasin.

## Tentang Project

**Monitoring WFH Komdigi Banjarmasin** merupakan sistem informasi yang dikembangkan untuk membantu proses pemantauan dan evaluasi pelaksanaan kebijakan Work From Home (WFH).

Aplikasi ini menyediakan pencatatan pelaksanaan WFH, pengelolaan data pegawai, proses pengajuan dan verifikasi WFH, serta penyajian informasi terkait efisiensi penggunaan sumber daya.

Melalui sistem ini, data pelaksanaan WFH dapat disajikan secara terstruktur sehingga memudahkan pihak terkait dalam melakukan pemantauan dan evaluasi.

## Fitur Utama

- **Dashboard Monitoring:** Menampilkan ringkasan informasi pelaksanaan WFH.
- **Manajemen Pegawai:** Mengelola data pegawai yang terdaftar dalam sistem.
- **Pengajuan WFH:** Memfasilitasi pegawai dalam mengajukan pelaksanaan WFH.
- **Verifikasi WFH:** Memfasilitasi admin dalam memeriksa dan memverifikasi pengajuan WFH.
- **Pelaksanaan WFH:** Mendukung pencatatan dan konfirmasi pelaksanaan WFH.
- **Monitoring Efisiensi:** Menampilkan estimasi penghematan BBM, penggunaan kendaraan, air, dan pengurangan emisi.
- **Dashboard Kepala Balai:** Menyediakan informasi monitoring untuk mendukung evaluasi pelaksanaan WFH.
- **Manajemen Pengguna:** Mengelola akun dan hak akses pengguna berdasarkan peran.

## Hak Akses Pengguna

Aplikasi memiliki beberapa jenis pengguna dengan hak akses yang berbeda:

| Pengguna | Hak Akses |
|---|---|
| Admin | Mengelola data pegawai, pengguna, kendaraan, pengajuan WFH, dan verifikasi. |
| Pegawai | Mengakses dashboard, mengajukan WFH, mencatat pelaksanaan, dan melihat informasi efisiensi. |
| Kepala Balai | Melihat dashboard monitoring dan informasi pelaksanaan WFH untuk keperluan pemantauan dan evaluasi. |

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel | Framework pengembangan aplikasi |
| Blade | Template engine untuk antarmuka |
| Tailwind CSS | Styling dan desain antarmuka |
| JavaScript | Mendukung interaksi pada halaman web |
| SQLite | Database untuk pengembangan |
| Composer | Manajemen dependensi PHP |
| NPM | Manajemen dependensi frontend |
| Vite | Build tool untuk aset frontend |

## Struktur Project

```text
monitoring-wfh-komdigi-banjarmasin/
├── app/
│   ├── Console/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   ├── Providers/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP sesuai dengan persyaratan versi Laravel pada `composer.json`.
- Composer.
- Node.js dan NPM.
- Database SQLite.
- Git (opsional, untuk pengelolaan source code).

## Instalasi dan Menjalankan Project

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di lingkungan lokal.

### 1. Clone Repository

```bash
git clone https://github.com/Alifcdg/monitoring-wfh-komdigi-banjarmasin.git
```

### 2. Masuk ke Direktori Project

```bash
cd monitoring-wfh-komdigi-banjarmasin
```

### 3. Install Dependensi Backend

```bash
composer install
```

### 4. Install Dependensi Frontend

```bash
npm install
```

### 5. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Siapkan Database

Pastikan konfigurasi database pada file `.env` sudah sesuai. Untuk pengembangan menggunakan SQLite, buat file database terlebih dahulu jika belum tersedia.

```powershell
New-Item database/database.sqlite -ItemType File
```

Kemudian jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

### 8. Jalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Pada terminal lain, jalankan frontend:

```bash
npm run dev
```

Aplikasi dapat diakses melalui:

```text
http://127.0.0.1:8000
```

## Tim Pengembang

Project ini dikembangkan secara berkelompok sebagai bagian dari kegiatan magang di Balai Pelatihan SDM Komunikasi dan Digital Banjarmasin.

| No. | Nama | NIM | Tanggung Jawab |
|---|---|---|---|
| 1 | [Alif Naufal]     | [C030324065] | Backend & Database |
| 2 | [M. Rifki Taruna] | [C030324128] | Frontend & UI/UX |

## Instansi Magang

**Balai Pelatihan SDM Komunikasi dan Digital Banjarmasin**  
Kementerian Komunikasi dan Digital Republik Indonesia.

## Lisensi

Project ini dikembangkan untuk keperluan kegiatan magang dan pembelajaran di lingkungan Politeknik Negeri Banjarmasin.
