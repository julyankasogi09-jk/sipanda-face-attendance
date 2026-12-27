# Product Requirements Document (PRD)
## Sistem Absensi Siswa Berbasis Scan Wajah (Webcam) — SMK Negeri 1 Trimurjo

| Informasi | Keterangan |
| :--- | :--- |
| **Nama Sistem** | Sistem Absensi Siswa Berbasis Scan Wajah (Webcam) |
| **Instansi** | SMK Negeri 1 Trimurjo |
| **Alamat** | Leman Benawi, Kec. Trimurjo, Kabupaten Lampung Tengah, Lampung 34172 |
| **Arsitektur** | Opsi B — Laravel (Web & Manajemen Data) + Python FastAPI & InsightFace (Face Recognition Engine) |
| **Database** | MySQL (Ternormalisasi 1NF – 3NF) |
| **Versi Dokumen** | 1.0 |

---

## 1. Latar Belakang & Tujuan
SMK Negeri 1 Trimurjo membutuhkan sistem pencatatan kehadiran siswa yang cepat, akurat, dan sulit dimanipulasi untuk menggantikan pencatatan absensi manual. Dengan memanfaatkan komputer dan webcam yang tersedia di sekolah, siswa cukup berdiri di depan webcam pada mode **Kiosk Absensi** untuk dikenali wajahnya secara otomatis tanpa harus memilih kelas atau melakukan login satu per satu.

### Tujuan Utama
1. Mempercepat proses absensi masuk dan pulang ratusan hingga ribuan siswa secara otomatis (*real-time*) menggunakan webcam sekolah.
2. Memastikan akurasi pengenalan wajah yang tinggi dengan **InsightFace** (*512-dimensional face embedding*) pada sisi backend Python.
3. Mempermudah Admin/TU dan Wali Kelas dalam memantau kehadiran harian, mengelola izin/sakit siswa, serta mencetak rekapitulasi laporan bulanan.

---

## 2. Arsitektur Sistem (Opsi B: Laravel + Python InsightFace)
Sistem dibagi menjadi dua layanan yang saling berkomunikasi melalui REST API lokal (`http://127.0.0.1:8001`):

1. **Web Application (Laravel 11/12 + PHP OOP + MySQL):**
   - Mengelola autentikasi pengguna (Admin & Wali Kelas).
   - Mengelola master data `kelas`, `siswa`, `pengaturan_jam`, `absensi`, dan `pengajuan_izin`.
   - Menyediakan antarmuka **Kiosk Webcam** (mengakses webcam browser dengan `getUserMedia`) yang mengirim frame gambar ke Python API atau melalui Laravel.
   - Menyediakan laporan harian & rekapitulasi bulanan per kelas/siswa (Export PDF).
2. **Face Recognition Service (Python + FastAPI + InsightFace + ONNXRuntime):**
   - Endpoint `POST /extract-embedding`: Menerima foto/frame wajah saat pendaftaran siswa, mendeteksi 1 wajah utama, dan mengembalikan vektor *embedding* (512 angka) ke Laravel untuk disimpan di MySQL.
   - Endpoint `POST /recognize`: Menerima frame dari Kiosk Webcam, mengekstrak *embedding* wajah, lalu mencocokkannya (*cosine similarity*) dengan seluruh *embedding* aktif di memori/database untuk mengembalikan `siswa_id` dan `confidence_score` secara instan (< 0.5 detik).
   - Endpoint `POST /reload-faces`: Memuat ulang cache *embedding* wajah ke memori Python setiap kali ada siswa baru yang mendaftarkan wajah.

---

## 3. Peran Pengguna & Hak Akses
1. **Admin (TU / Operator Sekolah):**
   - Mengelola akun Wali Kelas.
   - Mengelola data **Kelas** (CRUD).
   - Mengelola data **Siswa** (CRUD + import/input siswa).
   - Melakukan **Registrasi Wajah Siswa** (pengambilan sampel wajah via webcam sekolah atau upload pasfoto jelas).
   - Mengatur jadwal jam masuk & jam pulang (`jam_absensi`).
   - Membuka halaman **Kiosk Scan Wajah** di komputer piket/TU.
   - Mengelola data absensi manual, memverifikasi pengajuan izin/sakit, dan mencetak laporan harian/bulanan per kelas.
2. **Wali Kelas:**
   - Melihat dashboard kehadiran khusus kelas yang diampunya.
   - Menginput/memverifikasi data izin atau sakit siswa di kelasnya.
   - Melihat dan mengunduh rekapitulasi kehadiran bulanan kelasnya.

---

## 4. Batasan Sistem (*Out of Scope*)
- Tidak menggunakan pelacakan lokasi GPS/Geolocation (karena perangkat scan adalah webcam tetap di sekolah).
- Tidak mengelola nilai akademik, SPP/keuangan, atau jadwal pelajaran.
- Pengelompokan siswa hanya menggunakan tabel **`kelas`** (tanpa tabel jurusan terpisah; nama jurusan cukup menjadi bagian dari penamaan kelas, misalnya `X TKJ 1`, `XI AKL 2`).

---

## 5. Kebutuhan Fungsional
- **`FR-01` Autentikasi & RBAC:** Login Admin dan Wali Kelas dengan middleware pemisah hak akses.
- **`FR-02` Manajemen Kelas & Siswa:** CRUD data kelas dan siswa (NISN, nama lengkap, kelas, jenis kelamin, no. HP orang tua).
- **`FR-03` Registrasi Wajah (*Face Enrollment*):** Admin mengambil 1–3 sampel wajah siswa via webcam (atau upload foto) &rarr; dikirim ke Python InsightFace &rarr; vektor *embedding* disimpan di tabel `face_profiles`.
- **`FR-04` Kiosk Scan Wajah Otomatis:**
  - Webcam sekolah aktif secara kontinu (atau menangkap frame setiap 1 detik saat wajah terdeteksi).
  - Siswa berdiri di depan kamera tanpa memilih kelas.
  - Python InsightFace mencocokkan wajah dengan *threshold* kemiripan (mis. `cosine similarity >= 0.45`).
  - Scan pada rentang jam masuk mencatat `jam_masuk` (status `Hadir`); scan pada rentang jam pulang mencatat `jam_pulang`.
  - Mencegah *double scan* dalam jeda waktu singkat (cooldown, mis. 5 menit).
  - Menampilkan kartu notifikasi di layar: **Nama Siswa, Kelas, Jam, Status, dan Suara Beep/Konfirmasi**.
- **`FR-05` Pengelolaan Izin & Sakit:** Input/pengajuan izin atau sakit siswa oleh Admin/Wali Kelas; saat disetujui, sistem otomatis mengisi tabel `absensi` untuk rentang tanggal terkait.
- **`FR-06` Laporan Harian & Bulanan:** Rekapitulasi total Hadir, Izin, Sakit, dan Tidak Hadir per siswa/kelas menggunakan query agregasi SQL (tanpa menyimpan kolom hasil rekap di database) + Export PDF.

---

## 6. Desain Database Ternormalisasi (1NF – 3NF)
Skema lengkap tersedia pada file `schema_3nf.sql`. Berikut bukti pemenuhan normalisasinya:
- **1NF:** Setiap kolom bernilai atomik (tidak ada kolom majemuk/dipisah koma), tidak ada grup berulang, dan setiap tabel memiliki *Primary Key* unik.
- **2NF:** Semua tabel menggunakan *surrogate key* (`id`). Pada tabel `absensi` dengan kandidat kunci `(siswa_id, tanggal)`, seluruh kolom non-kunci (`status_id`, `jam_masuk`, `jam_pulang`, `confidence_score`, `keterangan`) bergantung penuh pada keseluruhan kunci tersebut.
- **3NF:** Tidak ada ketergantungan transitif:
  - Peran dipisah ke `roles`, akun login ke `users`, dan kelas ke `kelas` (hanya `kelas` tanpa tabel `jurusan`).
  - Data wajah (*embedding* 512-dimensi) dipisah ke `face_profiles` agar tabel `siswa` tidak membengkak dan mendukung banyak sampel wajah per siswa.
  - Referensi status (`Hadir`, `Izin`, `Sakit`, `Tidak Hadir`) dipisah ke `status_kehadiran`.
  - Rekapitulasi bulanan dihitung dinamis dengan SQL `COUNT(CASE WHEN ...)` tanpa kolom turunan.
