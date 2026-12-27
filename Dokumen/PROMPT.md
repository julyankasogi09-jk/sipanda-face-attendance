# Prompt Siap Pakai (Untuk Claude AI / Cursor / Antigravity)

Salin dan tempel prompt di bawah ini untuk membangun proyek **Sistem Absensi Siswa Berbasis Scan Wajah (Webcam + InsightFace) — SMK Negeri 1 Trimurjo**:

```text
Saya ingin membangun proyek Capstone "Sistem Absensi Siswa Berbasis Scan Wajah (Webcam)" untuk SMK Negeri 1 Trimurjo (Leman Benawi, Kec. Trimurjo, Kabupaten Lampung Tengah, Lampung 34172) menggunakan arsitektur Opsi B:
1. Web App: Laravel (PHP OOP) + MySQL
2. Face Recognition Engine: Python FastAPI + InsightFace (buffalo_l / arcface)

Ikuti spesifikasi berikut dengan ketat:

### 1. Peran Pengguna & Batasan
- Peran hanya ada 2:
  1. **Admin**: mengelola data akun wali kelas, data kelas (CRUD), data siswa (CRUD), registrasi wajah siswa via webcam sekolah atau upload foto, mengatur jam absensi (masuk & pulang), membuka halaman Kiosk Scan Wajah, mengelola absensi manual, memverifikasi izin/sakit, serta melihat dan mencetak laporan harian & bulanan (PDF).
  2. **Wali Kelas**: login, memantau kehadiran kelas yang diampunya, menginput/mengajukan izin/sakit siswa di kelasnya, dan melihat rekap bulanan kelasnya.
- **Batasan**:
  - Gunakan tabel `kelas` saja (JANGAN buat tabel `jurusan` terpisah; nama jurusan seperti `X TKJ 1`, `XI AKL 2` masuk ke `nama_kelas`).
  - JANGAN tambahkan pelacakan lokasi GPS/Geolocation.
  - Pada mode Kiosk Scan Wajah, siswa TIDAK perlu memilih kelas atau login; kamera langsung mengenali wajah siswa secara otomatis ke seluruh database wajah aktif.

### 2. Database MySQL (Wajib Ternormalisasi 1NF, 2NF, 3NF)
Buat Laravel Migrations & Seeders untuk 9 tabel berikut:
1. `roles` (`id`, `nama_role` [unique: admin, wali_kelas], `deskripsi`)
2. `users` (`id`, `role_id` FK, `username` unique, `email` unique, `password`, `nama_lengkap`, `is_active`, timestamps)
3. `kelas` (`id`, `nama_kelas` unique, `tingkat` [X/XI/XII], `wali_kelas_id` FK users nullable, `keterangan`, timestamps)
4. `siswa` (`id`, `kelas_id` FK, `nisn` unique, `nama_lengkap`, `jenis_kelamin` [L/P], `no_hp_ortu`, `alamat`, `is_active`, timestamps)
5. `face_profiles` (`id`, `siswa_id` FK, `embedding` longtext [JSON 512-dim vector], `foto_referensi` nullable, `is_active`, timestamps)
6. `status_kehadiran` (`id`, `kode_status` [unique: H,I,S,A], `nama_status` [unique: Hadir, Izin, Sakit, Tidak Hadir])
7. `jam_absensi` (`id`, `nama_pengaturan` unique, `jam_masuk_mulai`, `jam_masuk_selesai`, `jam_pulang_mulai`, `jam_pulang_selesai`, `is_active`, timestamps)
8. `absensi` (`id`, `siswa_id` FK, `status_id` FK, `tanggal`, `jam_masuk` nullable, `jam_pulang` nullable, `confidence_score` decimal(5,4) nullable, `keterangan` nullable, timestamps) + `UNIQUE(siswa_id, tanggal)`
9. `pengajuan_izin` (`id`, `siswa_id` FK, `status_id` FK, `tanggal_mulai`, `tanggal_selesai`, `alasan`, `lampiran_surat` nullable, `status_persetujuan` [pending, disetujui, ditolak], `diverifikasi_oleh` FK users nullable, timestamps)

### 3. Spesifikasi Layanan Python FastAPI (`face-service/`)
Buat microservice Python terpisah yang terhubung ke MySQL yang sama (atau dipanggil via HTTP dari Laravel) dengan endpoint:
- `POST /api/face/extract`: menerima gambar (multipart/base64), deteksi wajah dengan InsightFace (`FaceAnalysis`), pastikan tepat 1 wajah terdeteksi, kembalikan `embedding` (array 512 float).
- `POST /api/face/recognize`: menerima frame webcam, ekstrak embedding, bandingkan dengan seluruh `face_profiles` aktif di memori menggunakan *cosine similarity* (threshold >= 0.45), kembalikan `matched: true/false`, `siswa_id`, dan `confidence_score`.
- `POST /api/face/reload`: memuat ulang daftar embedding dari MySQL ke memori RAM.

### 4. Logika Kiosk Webcam & Absensi (Laravel)
- **Registrasi Wajah (Admin):** Di detail/edit siswa, Admin bisa menyalakan webcam atau upload foto -> kirim ke `/api/face/extract` -> simpan ke `face_profiles` (bisa 1-3 sampel sudut wajah per siswa) -> panggil `/api/face/reload`.
- **Kiosk Scan Wajah:**
  - Halaman layar penuh yang mengakses webcam (`navigator.mediaDevices.getUserMedia`).
  - Mengambil frame tiap ~1 detik -> kirim ke Laravel -> teruskan ke Python `/api/face/recognize`.
  - Jika cocok:
    - Cek `jam_absensi` aktif: jika di rentang `jam_masuk_mulai`..`jam_masuk_selesai` dan belum ada record hari ini -> buat record `absensi` (`status = Hadir`, `jam_masuk = now()`, `confidence_score`).
    - Jika di rentang `jam_pulang_mulai`..`jam_pulang_selesai` dan sudah ada `jam_masuk` tapi `jam_pulang` NULL -> update `jam_pulang = now()`.
    - Terapkan cooldown agar siswa yang masih berdiri di depan kamera tidak memicu request berulang.
    - Tampilkan kartu hasil (Nama Siswa, Kelas, Jam, Skor Kemiripan) dan bunyikan audio beep sukses.
- **Rekapitulasi & PDF:** Hitung total Hadir, Izin, Sakit, Tidak Hadir per siswa/kelas per bulan dengan query SQL dinamis dan sediakan Export PDF (`barryvdh/laravel-dompdf`).

### 5. Tahapan Pengerjaan
Kerjakan secara bertahap:
1. Struktur folder proyek (`laravel-app/` dan `face-service/`), daftar package Composer & `requirements.txt` Python.
2. Migrations, Eloquent Models + relasi, dan Seeders (data awal roles, status_kehadiran, jam_absensi, admin, wali kelas, beberapa kelas, dan contoh siswa).
3. Service Python FastAPI + InsightFace lengkap (`main.py`, `face_engine.py`).
4. Middleware Role, Auth, Controllers, Routes, dan Blade Views (termasuk halaman Kiosk Webcam & Registrasi Wajah).
5. Panduan menjalankan kedua server dan skenario pengujian.

Mulai dari langkah 1 dan 2 terlebih dahulu.
```
