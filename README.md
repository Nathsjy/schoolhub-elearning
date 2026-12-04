# SchoolHub — School E-Learning Management System

SchoolHub adalah platform sistem manajemen pembelajaran daring (*E-Learning*) terpadu berbasis web yang dirancang khusus untuk memfasilitasi kegiatan belajar mengajar di lingkungan sekolah secara digital, terstruktur, aman, dan efisien.

---

## 🚀 Fitur Utama & Peran Pengguna

### 1. Administrator
- **Dashboard Eksekutif**: Statistik total siswa, guru, kelas, mata pelajaran, serta grafik distribusi rombel via Chart.js.
- **Tahun Ajaran & Semester**: Manajemen tahun ajaran aktif serta pergantian semester ganjil/genap.
- **Manajemen Guru**: CRUD data guru, NIP, kualifikasi, pembuatan akun login otomatis peran Guru.
- **Manajemen Siswa**: CRUD data peserta didik, NIS/NISN, data orang tua, filter kelas, pembuatan akun login otomatis peran Siswa.
- **Manajemen Kelas & Rombel**: Pembuatan kelas, penetapan wali kelas, pengaturan siswa masuk/keluar kelas, penugasan mata pelajaran beserta guru pengampu.
- **Mata Pelajaran**: Pengelolaan kurikulum mapel dan kode standar kurikulum.
- **Pengumuman Sekolah**: Publikasi pengumuman ke seluruh civitas akademika atau role tertentu.

### 2. Guru (Tenaga Pendidik)
- **Dashboard Guru**: Ringkasan kelas yang diampu, siswa aktif, tugas berjalan, tugas menunggu evaluasi nilai, dan antrean pengumpulan terkini.
- **Ruang Kelas Saya**: Monitoring rombel kelas, daftar siswa, dan ringkasan aktivitas ajar.
- **Materi Pembelajaran**: Unggah berkas dokumen (PDF, Word, PPTX, gambar hingga 20MB) dan tautan eksternal/video daring (YouTube).
- **Tugas & Penilaian**: Pembuatan tugas dengan deadline, lampiran soal, skor maksimal, evaluasi pengumpulan siswa (download jawaban / baca catatan), penilaian (skor 0-100), dan feedback catatan guru yang otomatis tersinkronisasi ke buku nilai.
- **Ujian Online (CBT)**: Pembuatan ujian online pilihan ganda (A-E), acak soal, timer pengerjaan, kunci jawaban, dan perhitungan nilai otomatis (*auto-grading*).
- **Rekap Nilai Siswa**: Rekapitulasi nilai tugas dan ujian per mata pelajaran dan per rombel beserta rata-rata dan predikat (A, B, C, D).
- **Pengumuman Kelas**: Membuat pengumuman khusus untuk siswa di rombel kelas yang diampu.

### 3. Siswa (Peserta Didik)
- **Dashboard Siswa**: Progres mata pelajaran, pengingat tugas yang belum dikerjakan, tugas yang sudah dikumpulkan, jadwal ujian online aktif, dan nilai terbaru.
- **Mata Pelajaran**: Akses kurikulum kelas, daftar materi, tugas, dan ujian pada tiap mapel.
- **Materi Belajar**: Membaca petunjuk dan mengunduh berkas materi ajar sesuai kelasnya.
- **Pengumpulan Tugas**: Mengunggah lembar jawaban (file atau teks catatan). Sistem secara otomatis mendeteksi batas waktu dan memberi status *Tepat Waktu* atau *Terlambat*.
- **Ujian Online**: Pengerjaan ujian online interaktif dengan *real-time countdown timer* (Alpine.js), penyimpanan jawaban otomatis, dan auto-submit saat waktu habis.
- **Buku Nilai & Transkrip**: Melihat rekap nilai tugas dan ujian milik sendiri secara transparan lengkap dengan catatan evaluasi guru.
- **Pengumuman**: Akses informasi resmi dari sekolah dan guru kelas.

---

## 🛠️ Technology Stack

| Komponen | Teknologi |
| --- | --- |
| **Backend Framework** | Laravel 12 (PHP 8.5) Monolithic Architecture |
| **Database** | MySQL |
| **Authentication** | Custom Session Authentication dengan Rate Limiting & Role Redirect |
| **Authorization** | Spatie Laravel Permission (Roles: `admin`, `teacher`, `student`) |
| **Frontend UI** | Laravel Blade Engine & Tailwind CSS v4 |
| **Interactivity** | Alpine.js |
| **Icons** | Lucide Icons |
| **Data Visualization** | Chart.js |
| **Asset Bundler** | Vite v8 |

---

## 🔑 Akun Demo Siap Pakai

Semua akun demo di bawah ini menggunakan kata sandi (*password*) yang sama:
```text
password
```

| Peran | Email Login | Keterangan / Nama |
| --- | --- | --- |
| **Administrator** | `admin@schoolhub.test` | Administrator SchoolHub (Akses Penuh) |
| **Guru (Pengampu)** | `guru1@schoolhub.test` | Budi Santoso, M.Pd (Matematika / Wali X MIPA 1) |
| **Guru** | `guru2@schoolhub.test` | Siti Rahmawati, S.Pd (B. Indonesia / Wali XI MIPA 1) |
| **Guru** | `guru3@schoolhub.test` | Ahmad Fauzi, M.Kom (B. Inggris / Wali XII MIPA 1) |
| **Guru** | `guru4@schoolhub.test` | Dewi Lestari, S.Si (Fisika) |
| **Guru** | `guru5@schoolhub.test` | Rizky Pratama, M.Sc (Biologi) |
| **Siswa (Kelas X)** | `siswa1@schoolhub.test` s/d `siswa10@schoolhub.test` | Contoh: Aditya Pratama (`siswa1@schoolhub.test`) |
| **Siswa (Kelas XI)** | `siswa11@schoolhub.test` s/d `siswa20@schoolhub.test` | Contoh: Joko Susilo (`siswa11@schoolhub.test`) |
| **Siswa (Kelas XII)** | `siswa21@schoolhub.test` s/d `siswa30@schoolhub.test` | Contoh: Taufik Hidayat (`siswa21@schoolhub.test`) |

> [!TIP]
> Pada halaman login (`/login`), terdapat tombol pintas **Akun Demo Cepat** (Admin, Guru, Siswa) yang dapat diklik untuk mengisi formulir login secara instan dalam 1 klik!

---

## ⚙️ Panduan Instalasi & Menjalankan Aplikasi

### 1. Prasyarat Sistem
- PHP >= 8.3 (Aplikasi ini berjalan optimal pada PHP 8.5)
- Composer
- Node.js & NPM
- MySQL Server (misal via Laragon atau XAMPP)

### 2. Langkah Setup Proyek
1. **Clone / Buka Direktori Proyek**:
   ```bash
   cd c:\laragon\www\elearning
   ```

2. **Salin File Konfigurasi `.env`**:
   ```bash
   copy .env.example .env
   ```

3. **Pastikan Konfigurasi Database MySQL di `.env`**:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=schoolhub
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Instal Dependensi PHP & JavaScript**:
   ```bash
   composer install
   npm install
   ```

5. **Generate App Key**:
   ```bash
   php artisan key:generate
   ```

6. **Migrasi Database & Seeding Data Lengkap**:
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Buat Symlink Storage untuk File Upload**:
   ```bash
   php artisan storage:link
   ```

8. **Build Aset Frontend (Tailwind CSS & JavaScript)**:
   ```bash
   npm run build
   ```

9. **Jalankan Web Server Lokal**:
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui browser di: `http://localhost:8000`

---

## 🧪 Pengujian Otomatis (Automated Tests)

Aplikasi telah dilengkapi dengan **18 skenario Feature Test** yang menguji seluruh aspek fungsionalitas dan keamanan (Autentikasi, Otorisasi, Penugasan, Pengunggahan Berkas, Ujian Online CBT, dan Auto-grading):

```bash
php artisan test
```

Hasil pengujian:
```text
Tests:    18 passed (58 assertions)
Duration: ~2.5s
Result:   PASSED (100%)
```

---

## 📁 Struktur Direktori Penting

```text
elearning/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/         # Dashboard, Tahun Ajaran, Guru, Siswa, Kelas, Mapel, Pengumuman
│   │   ├── Auth/          # LoginController (Role-based redirect, rate limiter)
│   │   ├── Student/       # Dashboard, Mapel, Materi, Tugas, Ujian CBT, Nilai, Pengumuman
│   │   ├── Teacher/       # Dashboard, Kelas, Materi, Tugas, Ujian, Penilaian, Pengumuman
│   │   └── ProfileController.php
│   └── Models/            # Eloquent Models (User, Teacher, Student, SchoolClass, Assignment, Exam, dll)
├── database/
│   ├── migrations/        # 22 Migration Schema terelasi secara penuh dengan Foreign Keys
│   └── seeders/           # Seeder data master (Admin, 5 Guru, 30 Siswa, 3 Kelas, Mapel, Ujian, Tugas)
├── resources/
│   ├── css/               # Tailwind CSS v4 styling
│   ├── js/                # Alpine.js, Lucide Icons, Chart.js integrations
│   └── views/             # Blade Views (Layouts, Admin, Teacher, Student, Auth, Profile)
├── routes/
│   └── web.php            # 101 Routes terlindungi middleware role & auth
└── tests/
    └── Feature/           # Feature Tests (AuthenticationTest, AuthorizationTest, LearningManagementTest, ExamTest)
```
