<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/a05c5b4f-c712-410e-813d-b67a49d3e0a4" /># SIPANDA — Sistem Informasi Presensi dan Data Siswa

**SIPANDA** (*Sistem Informasi Presensi dan Data Siswa*) adalah aplikasi web presensi siswa berbasis **pengenalan wajah (*Face Recognition*)** yang dirancang untuk **SMK Negeri 1 Trimurjo**. Sistem ini menggabungkan antarmuka web **Laravel 12** dengan layanan AI **Python FastAPI + InsightFace** untuk mencatat kehadiran siswa secara otomatis melalui webcam tanpa kartu dan tanpa antrean.

---

## Fitur Utama

### 1. Kiosk Scan Wajah Otomatis
- **Pengenalan Wajah Global (*Real-Time*):** Siswa cukup menghadap webcam tanpa perlu memilih kelas terlebih dahulu.
- **3 Sesi Presensi Otomatis:** Mendukung pencatatan presensi **Masuk**, **Sholat Dzuhur**, dan **Pulang** secara otomatis sesuai jadwal jam sekolah.
- **Anti-Duplikat & Umpan Balik Audio:** Mencegah pencatatan ganda pada sesi yang sama serta memberikan notifikasi suara saat scan berhasil maupun gagal.

### 2. Manajemen Data Sekolah (Operator TU / Admin)
- **Data Kelas & Siswa:** Pengelolaan kelas dan siswa per jurusan dengan filter serta pencarian **AJAX instan** tanpa reload halaman.
- **Import Siswa Massal:** Dukungan import data siswa dari file Excel langsung di masing-masing kelas.
- **Registrasi Wajah Biometrik:** Pendaftaran wajah siswa melalui foto atau tangkapan webcam langsung, disimpan sebagai vektor *embedding* di MySQL.
- **Pengaturan Jam Absensi Dinamis:** Konfigurasi jam buka, batas terlambat, waktu sholat Dzuhur, dan jam pulang.

### 3. Portal Wali Kelas & Laporan
- **Dashboard Wali Kelas:** Akses khusus bagi wali kelas untuk memantau kehadiran siswa di kelas binaannya.
- **Pengajuan Izin & Sakit:** Pencatatan status izin/sakit siswa yang otomatis terintegrasi ke rekap kehadiran.
- **Rekap Harian & Bulanan (PDF):** Ekspor laporan presensi harian dan bulanan siap cetak menggunakan DomPDF.

---

## Tech Stack & Arsitektur

| Komponen | Teknologi |
| :--- | :--- |
| **Web Backend** | PHP 8.2+, Laravel 12 |
| **Frontend** | Blade Template, Tailwind CSS v4, Bootstrap 5, Bootstrap Icons, Vite |
| **Database** | MySQL / MariaDB (Skema ternormalisasi **3NF** di `schema_3nf.sql`) |
| **PDF Generator** | `barryvdh/laravel-dompdf` |
| **Face Recognition Service** | Python 3.10+, FastAPI, Uvicorn |
| **AI & Computer Vision** | InsightFace (`buffalo_l`), ONNX Runtime, OpenCV, NumPy |

### Alur Kerja Singkat
```text
[Webcam Kiosk (Browser)] ──(Frame Gambar)──▶ [Laravel 12 (Port 8002)]
                                                    │
                                                    ▼ (HTTP API)
[MySQL Database (3NF)] ◀──(Embedding 512-D)── [FastAPI + InsightFace (Port 8001)]
```

---

## Struktur Direktori

```text
Capstone-project/
├── Dokumen/              # Dokumentasi PRD, Schema 3NF, dan Manual Book PDF
├── face-service/         # Layanan Python FastAPI + InsightFace (port 8001)
│   ├── face_engine.py
│   ├── main.py
│   └── requirements.txt
├── laravel-app/          # Aplikasi web utama Laravel 12 (port 8002)
├── schema_3nf.sql        # Skema database MySQL 3NF
├── START_CAPSTONE.bat    # Script launcher otomatis (Windows / XAMPP)
├── .gitignore
└── README.md
```

---

## Cara Instalasi Lokal

### Prasyarat
- **XAMPP** (PHP >= 8.2 & MySQL/MariaDB)
- **Composer**
- **Node.js & NPM** (untuk build aset Vite/Tailwind)
- **Python 3.10+** (64-bit, centang *Add Python to PATH* saat instalasi)
- **Webcam** (internal laptop atau USB eksternal)

### 1. Clone Repository
```bash
git clone https://github.com/julyankasogi09-jk/sipanda-face-attendance.git
cd sipanda-face-attendance
```

### 2. Setup Database MySQL
1. Nyalakan service **MySQL** di XAMPP.
2. Buat database baru bernama `smkn1_trimurjo_absensi`.
3. Anda dapat mengimpor file `schema_3nf.sql` atau menjalankan migrasi Laravel pada langkah berikutnya.

### 3. Setup Python Face Recognition Service (`face-service`)
```bash
cd face-service
python -m venv venv
# Windows:
venv\Scripts\activate
# Linux/macOS:
# source venv/bin/activate

pip install -r requirements.txt
```
> **Catatan:** Saat pertama kali dijalankan, InsightFace akan mengunduh model `buffalo_l` secara otomatis ke direktori cache pengguna (`~/.insightface`). Pastikan koneksi internet tersedia pada proses pertama ini.

Jalankan layanan Face Recognition di port `8001`:
```bash
uvicorn main:app --host 127.0.0.1 --port 8001
```

### 4. Setup Aplikasi Web Laravel (`laravel-app`)
Buka terminal baru, masuk ke folder `laravel-app`:
```bash
cd laravel-app
composer install
npm install
npm run build
```

Salin file konfigurasi `.env.example` menjadi `.env`:
```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database dan URL service wajah di `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smkn1_trimurjo_absensi
DB_USERNAME=root
DB_PASSWORD=

FACE_SERVICE_URL=http://127.0.0.1:8001
```

Jalankan migrasi, seeder (jika diperlukan), dan buat *storage link*:
```bash
php artisan migrate --seed
php artisan storage:link
```

Jalankan server Laravel di port `8002`:
```bash
php artisan serve --host=127.0.0.1 --port=8002
```

Akses aplikasi melalui browser di: `http://127.0.0.1:8002`

> **Khusus Pengguna Windows + XAMPP:** Setelah semua dependensi terpasang, Anda juga dapat menjalankan seluruh service secara bersamaan menggunakan `START_CAPSTONE.bat`.

---

## Catatan Privasi & Keamanan (Portofolio)
- File `.env`, `vendor/`, `node_modules/`, cache log, backup database (`.sql` selain `schema_3nf.sql`), serta foto wajah siswa pada `laravel-app/storage/app/public/faces/` sengaja dikecualikan melalui `.gitignore` demi menjaga keamanan kredensial dan privasi data siswa.
- Untuk penggunaan produksi di sekolah, pastikan mengganti password akun default setelah login pertama.

---

**SIPANDA 2026** — Capstone Project untuk SMK Negeri 1 Trimurjo, Lampung Tengah.
