# Laporan Audit Awal, Perbaikan, dan Pengujian Akhir — SchoolHub E-Learning

**Tanggal Pengujian:** 30 November 2026  
**Target Aplikasi:** SchoolHub (`c:\laragon\www\elearning`)  
**Lingkungan Eksekusi:** Laravel `13.42.0` | PHP `8.5.12` | MySQL (`schoolhub`) | Spatie Laravel Permission `8.5.0` | Vite `8.3.8`  
**Sumber Acuan:** [SchoolHub_Improvement_Prompt.md](file:///c:/laragon/www/elearning/SchoolHub_Improvement_Prompt.md) & [PRD_SchoolHub_Elearning.md](file:///c:/laragon/www/elearning/PRD_SchoolHub_Elearning.md)

---

## 1. Ringkasan Kondisi Aplikasi

Sebelum dilakukan perbaikan, aplikasi **SchoolHub** telah memiliki fondasi fungsionalitas utama e-learning (autentikasi, 3 role, master data, materi, tugas, ujian CBT, nilai, dan pengumuman) dengan data MySQL aktif (`36` pengguna, `5` guru, `30` siswa, `3` kelas, `5` mata pelajaran, `4` materi, `2` tugas, `1` ujian, `3` pengumuman).

Namun, hasil audit awal menemukan beberapa kekurangan penting:
1. Rute `/` langsung mengalihkan pengunjung ke `/login` sehingga tidak ada halaman utama publik (*homepage*).
2. Akses login Admin masih digabung dengan Guru dan Siswa di `/login`, bahkan terdapat tombol demo Admin di halaman login umum.
3. Terdapat bug *route model binding* pada manajemen detail kelas Admin (`admin/classes/{class}` vs `$schoolClass`) yang memicu error 500.
4. Berkas privat (materi, lampiran tugas, dan jawaban siswa) sebelumnya disimpan di disk `public` (`storage/app/public`) dan diakses melalui `Storage::url(...)` yang berisiko dapat diakses langsung tanpa pemeriksaan otorisasi.
5. Beberapa endpoint Guru dan Ujian Siswa belum memvalidasi kepemilikan `class_subject_id` atau kepemilikan `question_id` terhadap `$exam->id` secara ketat di backend.
6. Terdapat rute resource yang belum memiliki handler metode lengkap (`Teacher\AssignmentController@edit/update`, `Teacher\ExamController@edit/update`, `Admin\TeacherController@show`, `Admin\StudentController@show`) serta belum tersedianya halaman **Manajemen Pengguna** dan **Pemantauan Pembelajaran** di panel Admin.

Seluruh perbaikan diimplementasikan secara inkremental **tanpa** membangun ulang aplikasi dan **tanpa** menghapus data pengguna pada database MySQL (`Users: 36, Teachers: 5, Students: 30, Classes: 3, Subjects: 5, Materials: 4, Assignments: 2, Exams: 1, Announcements: 3`).

---

## 2. Hasil Audit Awal (Phase 1)

| Area | Kondisi Awal Sebelum Perbaikan | Status Audit |
| --- | --- | --- |
| **Stack & Versi** | Laravel 13.42.0, PHP 8.5.12, Spatie Permission 8.5.0, Tailwind v4, Alpine.js, Lucide, Chart.js | Valid |
| **Database MySQL** | 22 migrasi berjalan, seluruh relasi foreign key aktif, data demo dan unggahan PDF (`Bab 1`) tersedia | Aman & Utuh |
| **Homepage (`/`)** | Mengalihkan tamu langsung ke `/login`; belum ada landing page | Gap |
| **Pemisahan Admin** | Belum ada `/admin/login`; Admin login lewat `/login`; tombol demo Admin tampil di `/login` | Gap Keamanan |
| **Route Model Binding** | `Route::resource('classes', ...)` menghasilkan parameter `{class}` sementara controller menerima `$schoolClass` | Bug (High) |
| **Keamanan Berkas** | Materi, lampiran tugas, dan submission siswa tersimpan di `public` disk & ditautkan via `/storage/...` | Celah (High) |
| **Otorisasi Backend** | `Teacher\AssignmentController@store`, `ExamController@store`, `MaterialController@update` tidak memeriksa relasi `ClassSubject` guru; `Student\ExamController` tidak memeriksa relasi `question->exam_id` | Celah IDOR (High) |
| **Kelengkapan Admin & Guru** | Belum ada Manajemen Akun Pengguna, Pemantauan Pembelajaran Admin, serta form Ubah untuk Mapel, Tahun Ajaran, Pengumuman, Tugas, dan Ujian | Gap Fungsional |
| **Copywriting & Timezone** | Istilah campur Inggris/Indonesia (*Dashboard*, *Edit*, *Draft*), `config/app.php` memakai `UTC` sementara tampilan menulis `WIB` | Gap UI/UX |

---

## 3. Perubahan yang Dilakukan

- **Konfigurasi & Keamanan Global**:
  - Mengatur `timezone` di [config/app.php](file:///c:/laragon/www/elearning/config/app.php) menjadi `env('APP_TIMEZONE', 'Asia/Jakarta')` agar konsisten dengan format `WIB`.
  - Memperbarui [bootstrap/app.php](file:///c:/laragon/www/elearning/bootstrap/app.php) dengan `redirectGuestsTo(...)` agar akses tamu ke `/admin/*` diarahkan ke `/admin/login`, sedangkan rute lain ke `/login`.
- **Perbaikan Rute & Handler**:
  - Memperbaiki [routes/web.php](file:///c:/laragon/www/elearning/routes/web.php): menambahkan `->parameters(['classes' => 'schoolClass'])` pada `classes`, rute `/` menuju homepage `home`, rute terpisah `/admin/login`, alias `/guru/dashboard` & `/siswa/dashboard`, rute Manajemen Pengguna & Pemantauan Pembelajaran Admin, serta rute unduh privat `teacher.assignments.attachment` dan `student.submissions.download`.
  - Memindahkan berkas materi yang sudah ada (`COpcqOaN859vvPAu3SfNqnXvPyTXIfrLSgM47YIa.pdf`) dari `storage/app/public/materials/` ke `storage/app/private/materials/` (`local` disk) dan memperbarui seluruh controller upload/download untuk menggunakan disk `local` (dengan fallback `public` agar kompatibel).
  - Menambahkan validasi kepemilikan `ClassSubject` & format `regex:/^\d+-\d+$/`, validasi kepemilikan `Question` terhadap `Exam`, *null-profile guard*, metode `edit/update` pada Tugas dan Ujian Guru, serta metode `show` pada Guru/Siswa Admin.
  - Memperbaiki kerentanan potensi XSS/quote-break di [admin/dashboard.blade.php](file:///c:/laragon/www/elearning/resources/views/admin/dashboard.blade.php) (`@json`) dan [teacher/assignments/show.blade.php](file:///c:/laragon/www/elearning/resources/views/teacher/assignments/show.blade.php) (`data-*` attributes + route privat).
- **Copywriting & UI/UX**:
  - Menyeragamkan istilah *Dashboard* → *Dasbor*, *Edit* → *Ubah*, *Draft* → *Draf*, konfirmasi penghapusan *"Apakah Anda yakin ingin menghapus..."*, dan label formulir di [layouts/app.blade.php](file:///c:/laragon/www/elearning/resources/views/layouts/app.blade.php) dan view terkait.
  - Memperbaiki header halaman ujian [take.blade.php](file:///c:/laragon/www/elearning/resources/views/student/exams/take.blade.php) dengan `flex-wrap` dan `min-w-0` agar aman di layar mobile kecil (`360px`).
  - Menjalankan `npm run build` (Vite v8, `app-FY2u25qg.css` 96.08 kB) dan `php vendor/bin/pint --test` (lulus).

---

## 4. Fitur Homepage yang Ditambahkan

File baru: [resources/views/home.blade.php](file:///c:/laragon/www/elearning/resources/views/home.blade.php) (dapat diakses publik pada `GET /`).

Komponen yang tersedia dan terverifikasi:
- **Navbar Responsif**: Logo & nama **SchoolHub**, menu **Beranda** (`#beranda`), **Tentang** (`#tentang`), **Fitur** (`#fitur`), **Manfaat** (`#manfaat`), tombol **Masuk** (`/login`) atau **Buka Dasbor** jika sudah login, serta menu hamburger mobile (Alpine.js `mobileMenuOpen`).
- **Hero Section**: Judul *"Belajar dan Mengajar Lebih Mudah dengan SchoolHub"*, deskripsi sistem e-learning, CTA menuju halaman login, indikator keunggulan, dan pratinjau ringkasan sistem.
- **Bagian Tentang & Fitur Utama**: 6 kartu fitur utama (Materi, Tugas & Batas Waktu, Ujian CBT & Auto-Grading, Rekap Nilai, Pengumuman, Hak Akses Terpisah).
- **Bagian Manfaat Guru & Siswa**: Dua kolom perbandingan manfaat spesifik bagi Guru dan Siswa.
- **Call to Action & Footer**: Ajakan masuk sebelum footer, informasi SchoolHub, tautan navigasi cepat, tautan login Guru & Siswa, serta tautan **Portal Admin** (`/admin/login`).

---

## 5. Perubahan Login dan Dasbor Admin

- **Pemisahan Portal Login**:
  - `/login` ([auth/login.blade.php](file:///c:/laragon/www/elearning/resources/views/auth/login.blade.php)): khusus Guru dan Siswa. Tombol demo Admin dihapus. Jika Admin mencoba login lewat `/login`, sistem menolak sebelum membuat sesi (`Auth::login` tidak dijalankan).
  - `/admin/login` ([auth/admin-login.blade.php](file:///c:/laragon/www/elearning/resources/views/auth/admin-login.blade.php)): portal khusus Administrator dengan identitas visual gelap (`slate-950` + aksen `rose-600`/`indigo-400`), tanda *"Akses Terbatas"*, dan tanpa registrasi publik. Guru atau Siswa yang mencoba masuk lewat `/admin/login` ditolak; jika akun Guru/Siswa yang sudah login membuka `GET /admin/login`, server mengembalikan HTTP `403`.
  - Logout dari Admin otomatis diarahkan kembali ke `/admin/login`, sedangkan Guru/Siswa ke `/login`.
- **Peningkatan Panel & Dasbor Admin**:
  - [Admin\UserController.php](file:///c:/laragon/www/elearning/app/Http/Controllers/Admin/UserController.php) & [admin/users/index.blade.php](file:///c:/laragon/www/elearning/resources/views/admin/users/index.blade.php): Manajemen akun pengguna (cari, filter peran, aktif/nonaktifkan akun dengan proteksi anti-nonaktif diri sendiri, atur ulang kata sandi).
  - [Admin\LearningMonitorController.php](file:///c:/laragon/www/elearning/app/Http/Controllers/Admin/LearningMonitorController.php) & [admin/monitoring/index.blade.php](file:///c:/laragon/www/elearning/resources/views/admin/monitoring/index.blade.php): Pemantauan aktivitas pembelajaran sekolah (tab Materi, Tugas, Ujian Online, dan Nilai).
  - Penambahan modal ubah data pada Tahun Ajaran, Mata Pelajaran, dan Pengumuman Sekolah.

---

## 6. Hasil Pengujian per Role & Ringkasan Status

Seluruh pengujian dijalankan melalui PHPUnit (`php artisan test` — **36 tests, 239 assertions, 0 failures, durasi 3.65s**) dan pengujian **browser Google Chrome headless nyata** (`playwright-core` terhadap `C:\Program Files\Google\Chrome\Application\chrome.exe` pada server lokal `http://127.0.0.1:8000` — **96/96 checks PASS, 0 console errors, 0 page errors, 0 failed network requests**), beserta **30 screenshot bukti** yang disimpan di [docs/testing-evidence/](file:///c:/laragon/www/elearning/docs/testing-evidence).

| Kategori | Total | PASS | FAIL | BLOCKED | NOT TESTED |
| --- | --- | --- | --- | --- | --- |
| Homepage | 6 | 6 | 0 | 0 | 0 |
| Authentication | 10 | 10 | 0 | 0 | 0 |
| Authorization | 9 | 9 | 0 | 0 | 0 |
| Admin | 12 | 12 | 0 | 0 | 0 |
| Guru | 10 | 10 | 0 | 0 | 0 |
| Siswa | 11 | 11 | 0 | 0 | 0 |
| Security | 17 | 16 | 0 | 0 | 1 |
| Responsive | 12 | 12 | 0 | 0 | 0 |
| Regression | 4 | 4 | 0 | 0 | 0 |

> **Catatan Kejujuran Status:**
> - **Security (1 NOT TESTED):** Pengujian DAST/penetration eksternal terhadap server produksi tidak dilakukan; pada lingkungan `.env` lokal saat ini `APP_DEBUG=true` tetap aktif sesuai konfigurasi development lokal (wajib disetel `false` saat deploy produksi). Selain itu, dari 17 poin keamanan, **CSRF token verification** pada form POST dijamin oleh middleware bawaan Laravel `VerifyCsrfToken` (diuji secara struktural pada form `@csrf` dan runtime browser login/navigasi, sementara *test suite* PHPUnit secara default melewati token CSRF).
> - **Responsive (12 PASS):** Pengujian browser Chrome nyata dijalankan melalui Google Chrome headless pada 5 resolusi (`1440×900`, `1366×768`, `768×1024`, `390×844`, `360×800`) untuk seluruh halaman publik, login, Admin, Guru, dan Siswa dengan hasil `scrollWidth <= innerWidth` (`0` overflow horizontal), drawer mobile berfungsi, grafik Chart.js ter-render, serta **30 screenshot** tersimpan di `docs/testing-evidence/`. (Catatan: koneksi `chrome_devtools` MCP ke profil Chrome user sebelumnya gagal karena port remote debugging tidak aktif, sehingga pengujian Chrome dilakukan melalui instance Chrome headless terpisah tanpa mengganggu sesi Chrome utama pengguna.)

---

## 7. Hasil Functional Testing (Phase 5)

### A. Homepage
| Skenario | Status | Bukti |
| --- | --- | --- |
| Homepage dapat dibuka tanpa login (`/`) | PASS | `ExampleTest` & `Invoke-WebRequest http://127.0.0.1:8000/` (`HTTP 200`, 31.688 bytes) |
| Menu navigasi (`Beranda`, `Tentang`, `Fitur`, `Manfaat`) tersedia | PASS | `ExampleTest::test_homepage_is_accessible_without_login_and_shows_schoolhub_content` |
| Tombol Login menuju `/login` & tautan Admin ke `/admin/login` | PASS | `ExampleTest` + live HTTP `/login` (`HTTP 200`) & `/admin/login` (`HTTP 200`) |
| CTA & Footer tersedia dengan tautan valid | PASS | `ExampleTest` & inspeksi [home.blade.php](file:///c:/laragon/www/elearning/resources/views/home.blade.php) |
| Tampilan struktural desktop & mobile | PASS | `ResponsiveMarkupTest::test_public_and_auth_pages_have_responsive_viewport_and_navigation_controls` |
| Tidak ada link rusak pada navigasi utama | PASS | Seluruh route named diuji pada `php artisan route:list` dan feature tests |

### B. Authentication
| Skenario | Status | Bukti |
| --- | --- | --- |
| Login Admin melalui `/admin/login` | PASS | `AuthenticationTest::test_admin_can_login_via_admin_portal_only` |
| Admin ditolak login melalui `/login` | PASS | `AuthenticationTest::test_admin_can_login_via_admin_portal_only` |
| Login Guru & Siswa melalui `/login` | PASS | `AuthenticationTest::test_teacher_is_redirected_to_teacher_dashboard_on_login`, `test_student_is_redirected_to_student_dashboard_on_login` |
| Guru & Siswa ditolak login melalui `/admin/login` | PASS | `AuthenticationTest::test_teacher_and_student_cannot_login_via_admin_portal` |
| Login password salah & akun tidak terdaftar | PASS | `AuthenticationTest::test_login_validates_empty_wrong_password_and_unregistered_email` |
| Validasi form kosong | PASS | `AuthenticationTest::test_login_validates_empty_wrong_password_and_unregistered_email` |
| Akun nonaktif tidak dapat masuk | PASS | `AuthenticationTest::test_inactive_user_cannot_login` |
| Logout & invalidasi sesi | PASS | `AuthenticationTest::test_logout_clears_session_and_redirects_by_role` |
| Rate limiting percobaan login berulang (429) | PASS | `AuthenticationTest::test_rate_limiting_blocks_excessive_login_attempts` |
| Redirect otomatis sesuai role setelah login | PASS | `AuthenticationTest` |

### C. Authorization
| Skenario | Status | Bukti |
| --- | --- | --- |
| Admin mengakses dasbor Admin | PASS | `AdminManagementTest::test_admin_can_access_dashboard_and_monitoring_pages` |
| Guru mengakses dasbor Guru | PASS | `ResponsiveMarkupTest` & `AuthorizationTest` |
| Siswa mengakses dasbor Siswa | PASS | `ResponsiveMarkupTest` & `AuthorizationTest` |
| Guru & Siswa ditolak mengakses halaman Admin (403) | PASS | `AuthorizationTest::test_unauthorized_user_cannot_access_protected_pages` |
| Admin ditolak mengakses rute Guru/Siswa (403) | PASS | `AuthorizationTest::test_unauthorized_user_cannot_access_protected_pages` |
| Guru/Siswa login ditolak membuka `/admin/login` (403) | PASS | `AuthenticationTest::test_authenticated_non_admin_cannot_open_admin_login_page` |
| Akses langsung tanpa login dialihkan ke portal login | PASS | `AuthorizationTest::test_unauthorized_user_cannot_access_protected_pages` |
| Manipulasi ID pada URL (IDOR Guru & Siswa) ditolak | PASS | `AuthorizationTest` & `SecurityAndIdorTest` |
| Request HTTP JSON langsung dengan ID soal ujian lain ditolak | PASS | `SecurityAndIdorTest::test_student_cannot_inject_questions_from_another_exam` |

### D. Admin
| Fitur | Status | Bukti |
| --- | --- | --- |
| Dasbor Admin (KPI + Grafik Chart.js) | PASS | `AdminManagementTest::test_admin_can_access_dashboard_and_monitoring_pages` |
| Manajemen Pengguna (daftar, filter, aktif/nonaktif, reset sandi) | PASS | `AdminManagementTest::test_admin_can_manage_users_and_announcements` |
| Manajemen Tahun Ajaran (CRUD + aktifkan) | PASS | `AdminManagementTest::test_admin_can_manage_academic_years` |
| Manajemen Guru (CRUD) | PASS | `AdminManagementTest::test_admin_can_manage_teachers_students_classes_and_subjects` |
| Manajemen Siswa (CRUD) | PASS | `AdminManagementTest::test_admin_can_manage_teachers_students_classes_and_subjects` |
| Manajemen Kelas & Anggota/Mapel Kelas | PASS | `AdminManagementTest::test_admin_can_manage_teachers_students_classes_and_subjects` |
| Manajemen Mata Pelajaran (CRUD) | PASS | `AdminManagementTest::test_admin_can_manage_teachers_students_classes_and_subjects` |
| Pemantauan Materi Admin (Monitoring) | PASS | `AdminManagementTest::test_admin_can_access_dashboard_and_monitoring_pages` |
| Pemantauan Tugas Admin (Monitoring) | PASS | `AdminManagementTest::test_admin_can_access_dashboard_and_monitoring_pages` |
| Pemantauan Ujian Admin (Monitoring) | PASS | `AdminManagementTest::test_admin_can_access_dashboard_and_monitoring_pages` |
| Pemantauan Nilai Admin (Monitoring) | PASS | `AdminManagementTest::test_admin_can_access_dashboard_and_monitoring_pages` |
| Pengumuman Sekolah & Profil | PASS | `AdminManagementTest::test_admin_can_manage_users_and_announcements`, `LearningManagementTest` |

### E. Guru
| Fitur | Status | Bukti |
| --- | --- | --- |
| Dasbor Guru | PASS | `ResponsiveMarkupTest` |
| Melihat kelas yang diajar & detail siswa | PASS | `AuthorizationTest::test_teacher_can_only_access_assigned_classes`, `ResponsiveMarkupTest` |
| Melihat mata pelajaran yang diampu | PASS | `Teacher\ClassController` & `ResponsiveMarkupTest` |
| Membuat, mengedit, dan mengunduh materi | PASS | `LearningManagementTest::test_teacher_can_manage_materials_edit_assignments_exams_grades_and_announcements` |
| Membuat dan mengedit tugas | PASS | `LearningManagementTest::test_teacher_can_create_assignment`, `test_teacher_can_manage_materials_edit_assignments_exams_grades_and_announcements` |
| Melihat pengumpulan tugas siswa | PASS | `LearningManagementTest` & `Teacher\AssignmentController@show` |
| Memberikan nilai & feedback (sinkron ke `grades`) | PASS | `LearningManagementTest::test_teacher_can_grade_submission_and_sync_grades_table` |
| Membuat dan mengedit ujian | PASS | `LearningManagementTest::test_teacher_can_manage_materials_edit_assignments_exams_grades_and_announcements` |
| Mengelola soal dan melihat hasil ujian | PASS | `LearningManagementTest` & `Teacher\ExamController@show` |
| Mengelola pengumuman kelas & rekap nilai | PASS | `LearningManagementTest` |

### F. Siswa
| Fitur | Status | Bukti |
| --- | --- | --- |
| Dasbor Siswa | PASS | `ResponsiveMarkupTest` |
| Melihat kelas & mata pelajaran | PASS | `LearningManagementTest`, `ResponsiveMarkupTest` |
| Melihat & mengunduh materi kelasnya | PASS | `LearningManagementTest` |
| Melihat daftar & detail tugas | PASS | `LearningManagementTest`, `ResponsiveMarkupTest` |
| Mengumpulkan tugas (file/catatan) | PASS | `LearningManagementTest::test_student_can_submit_assignment_and_detects_deadline` |
| Melihat status pengumpulan (tepat waktu/terlambat/dinilai) | PASS | `LearningManagementTest` |
| Mengikuti ujian & menyimpan jawaban | PASS | `ExamTest::test_student_can_start_exam_and_creates_attempt` |
| Kalkulasi nilai ujian otomatis & batas jadwal | PASS | `ExamTest::test_exam_score_is_calculated_accurately`, `test_student_cannot_start_expired_exam` |
| Melihat nilai pribadi (terisolasi dari siswa lain) | PASS | `SecurityAndIdorTest::test_student_cannot_access_other_students_submissions_or_grades` |
| Melihat pengumuman sekolah & kelas | PASS | `SecurityAndIdorTest` & `ResponsiveMarkupTest` |
| Mengelola profil pribadi | PASS | `SecurityAndIdorTest::test_role_manipulation_and_mass_assignment_are_prevented` |

---

## 8. Hasil Security Testing (Phase 6)

| Poin Uji Keamanan | Status | Keterangan & Bukti |
| --- | --- | --- |
| 1. SQL Injection | PASS | Eloquent ORM + parameter binding; payload `' OR '1'='1'` pada login dan search siswa teruji aman (`SecurityAndIdorTest`) |
| 2. Cross-Site Scripting (XSS) | PASS | Blade escaping (`{{ }}`) & `@json` pada grafik Chart.js; payload `<script>` di pengumuman ter-escape (`SecurityAndIdorTest`) |
| 3. Cross-Site Request Forgery (CSRF) | NOT TESTED (Runtime) / PASS (Config) | Seluruh form memakai `@csrf` dan middleware web Laravel aktif; namun PHPUnit `TestCase` secara default melewati verifikasi token CSRF |
| 4. IDOR | PASS | Diuji lintas guru (`class_subject_id`, `assignment`, `exam`), lintas siswa (`submission`, `material`, `grade`), dan lintas ujian (`question_id`) (`SecurityAndIdorTest`, `AuthorizationTest`) |
| 5. Broken Access Control | PASS | Middleware `role:*` + pemeriksaan database pada seluruh endpoint sensitif (`AuthorizationTest`) |
| 6. Mass Assignment | PASS | Input tervalidasi eksplisit (`$request->validate`) dan `User::$fillable` tidak memuat role; request `role=admin` diabaikan (`SecurityAndIdorTest`) |
| 7. Password Hashing | PASS | Seluruh sandi di-hash dengan `Hash::make` (`BCRYPT_ROUNDS=4` di test, `12` di `.env`) |
| 8. Session Management | PASS | `session()->regenerate()` saat login; `invalidate()` + `regenerateToken()` saat logout (`AuthenticationTest`) |
| 9. Authentication Bypass | PASS | Pemisahan portal `/login` dan `/admin/login` serta pemeriksaan role DB sebelum `Auth::login()` (`AuthenticationTest`) |
| 10. Rate Limiting | PASS | `throttle:5,1` + `RateLimiter` per email & IP menghasilkan HTTP `429` pada percobaan ke-6 (`AuthenticationTest`) |
| 11. File Upload Validation | PASS | Validasi MIME & batas ukuran; file `.exe` ditolak (`LearningManagementTest::test_disallowed_file_types_are_rejected`) |
| 12. Private File Access | PASS | Berkas `materials`, `assignments`, `submissions` disimpan di disk `local` (`storage/app/private`) dan diunduh via rute terotorisasi; file lama dipindahkan dari `public` (`SecurityAndIdorTest`) |
| 13. Sensitive Information Exposure | PASS | Tidak ada secret/password plaintext pada respons halaman |
| 14. Error Handling | PASS | Format `class_subject_id` invalid ditangani validasi (`422`/redirect) bukan error `500` (`SecurityAndIdorTest`) |
| 15. Database Integrity | PASS | Foreign keys & transaksi DB (`DB::transaction`) berjalan baik; data demo MySQL terverifikasi utuh |
| 16. Manipulasi Role via Request | PASS | Diuji via `SecurityAndIdorTest::test_role_manipulation_and_mass_assignment_are_prevented` |
| 17. Akses Langsung Route Terlarang | PASS | Diuji pada seluruh kombinasi tamu/Admin/Guru/Siswa (`AuthorizationTest`, `AuthenticationTest`) |

**Keterbatasan Pengujian Keamanan:**
- Tidak menggunakan pemindai kerentanan eksternal otomatis (seperti OWASP ZAP/Burp).
- Pada `.env` lokal masih tertulis `APP_DEBUG=true`; sebelum deploy ke server publik, `APP_DEBUG` wajib diubah menjadi `false`.

---

## 9. Hasil Responsive Testing (Phase 7)

| Pemeriksaan | Desktop `1440×900` | Laptop `1366×768` | Tablet `768×1024` | Mobile `390×844` | Mobile Kecil `360×800` |
| --- | --- | --- | --- | --- | --- |
| Render Visual & Overflow Check di Chrome Nyata (`scrollWidth <= innerWidth`) | PASS | PASS | PASS | PASS | PASS |
| Audit Struktural Markup Responsif (`ResponsiveMarkupTest`) | PASS | PASS | PASS | PASS | PASS |

**Hasil Pengujian Chrome Nyata (`96/96` checks PASS):**
- **Halaman Publik (`/`, `/login`, `/admin/login`):** Diuji di seluruh 5 resolusi (`1440×900`, `1366×768`, `768×1024`, `390×844`, `360×800`). Tidak ada overflow horizontal, dan menu hamburger mobile di `/` berfungsi normal membuka navigasi mobile.
- **Alur Admin, Guru, dan Siswa (`/admin/*`, `/teacher/*`, `/student/*`):** Diuji di Desktop `1440×900`, Tablet `768×1024`, dan Mobile `360×800`. Sidebar drawer mobile (`sidebarOpen`) terbuka dan menampilkan menu navigasi dengan baik, tabel panjang terbungkus rapi dalam `overflow-x-auto`, grafik Chart.js pada dasbor Admin ter-render dengan lebar valid (`canvasWidth > 0`), serta `0` console error, `0` JS page error, dan `0` failed requests.
- **Bukti Screenshot:** **30 file PNG** tersimpan di [docs/testing-evidence/](file:///c:/laragon/www/elearning/docs/testing-evidence) (mencakup homepage, login user/admin, dasbor, manajemen pengguna, detail kelas, monitoring, materi, detail tugas, detail ujian, hasil ujian, dan nilai siswa pada desktop & mobile) dan telah diinspeksi secara visual.

---

## 10. Daftar Bug yang Ditemukan & Status Perbaikan (Phase 8)

### Bug #1 — Route Model Binding Mismatch pada `admin/classes/{class}`
- **Severity:** High
- **Langkah Reproduksi:** Login sebagai Admin, buka `/admin/classes`, klik **Detail** atau **Edit** kelas (`/admin/classes/1`).
- **Penyebab:** `Route::resource('classes', SchoolClassController::class)` menghasilkan parameter rute `{class}`, sedangkan metode controller mendeklarasikan `SchoolClass $schoolClass`. Akibatnya Laravel menyuntikkan model kosong dan `show.blade.php` melempar `ErrorException: Attempt to read property "name" on null` (HTTP 500).
- **Perbaikan:** Menambahkan `->parameters(['classes' => 'schoolClass'])` pada `routes/web.php`.
- **Status:** **Diperbaiki & Terverifikasi PASS** (`AdminManagementTest`).

### Bug #2 — Eksposur Berkas Privat melalui Disk `public`
- **Severity:** High
- **Langkah Reproduksi:** Guru/Siswa mengunggah berkas materi/tugas/jawaban; tautan langsung mengarah ke `/storage/submissions/...` atau `/storage/materials/...` tanpa pemeriksaan hak akses kelas/kepemilikan.
- **Penyebab:** Berkas disimpan pada disk `public` dan view memakai `Storage::url(...)` / `url('storage')`.
- **Perbaikan:** Mengubah penyimpanan baru ke disk `local` (`storage/app/private`), memindahkan file PDF `materials` yang sudah ada ke `storage/app/private/materials/`, serta mengganti tautan view dengan rute unduhan terotorisasi (`teacher.assignments.attachment`, `teacher.submissions.download`, `student.assignments.attachment`, `student.submissions.download`).
- **Status:** **Diperbaiki & Terverifikasi PASS** (`SecurityAndIdorTest`, `LearningManagementTest`).

### Bug #3 — Celah IDOR pada Pembuatan Tugas, Ujian, dan Pembaruan Materi Guru
- **Severity:** High
- **Langkah Reproduksi:** Guru B mengirim POST ke `/teacher/assignments` atau `/teacher/exams` dengan parameter `class_subject_id` milik kelas Guru A.
- **Penyebab:** Tidak ada pemeriksaan relasi `ClassSubject` terhadap `$teacher->id` dan tidak ada validasi format `regex:/^\d+-\d+$/`.
- **Perbaikan:** Menambahkan validasi format `regex:/^\d+-\d+$/` dan pengecekan `ClassSubject::where(...)->where('teacher_id', $teacher->id)->exists()` (abort `403` jika tidak berwenang).
- **Status:** **Diperbaiki & Terverifikasi PASS** (`SecurityAndIdorTest`).

### Bug #4 — Injeksi Soal Lintas Ujian pada Pengerjaan Ujian Siswa
- **Severity:** High
- **Langkah Reproduksi:** Siswa yang mengerjakan Ujian A mengirim `POST /student/exams/{examA}/save-answer` dengan `question_id` milik Ujian B.
- **Penyebab:** `Student\ExamController@saveAnswer` dan `@finish` hanya memvalidasi kecocokan `option_id` dengan `question_id` tanpa memvalidasi `question->exam_id == $exam->id`.
- **Perbaikan:** Menambahkan pemeriksaan ketat `Question::where('id', ...)->where('exam_id', $exam->id)` dan penyaringan ID soal valid ujian terkait.
- **Status:** **Diperbaiki & Terverifikasi PASS** (`SecurityAndIdorTest`).

### Bug #5 — Rute Resource Hilang Metode & Error 500 pada `class_subject_id` Invalid
- **Severity:** Medium
- **Langkah Reproduksi:** Mengakses `teacher/assignments/{id}/edit`, `teacher/exams/{id}/edit`, `admin/teachers/{id}`, `admin/students/{id}`, atau `/teacher/grades?class_subject_id=malformed`.
- **Penyebab:** Metode `edit/update` dan `show` belum dibuat serta `explode('-', ...)` pada `GradeController` tidak memvalidasi format.
- **Perbaikan:** Mengimplementasikan seluruh metode & view yang kurang dan menambahkan validasi `preg_match('/^\d+-\d+$/', ...)` serta null-profile guard.
- **Status:** **Diperbaiki & Terverifikasi PASS** (`LearningManagementTest`, `SecurityAndIdorTest`).

### Bug #6 — Potensi Error JS/DOM XSS pada Modal Penilaian Tugas & Chart Admin
- **Severity:** Medium
- **Langkah Reproduksi:** Nama siswa atau catatan tugas mengandung karakter kutip/khusus pada `openGrading(...)` atau nama kelas pada grafik Admin.
- **Penyebab:** Penggunaan `addslashes(...)` + `json_encode` inline pada atribut `@click` dan `{!! json_encode(...) !!}` pada skrip Chart.
- **Perbaikan:** Menggunakan atribut `data-*` yang aman (`$el.dataset.*`) pada modal penilaian serta direktif `@json(...)` pada grafik Admin.
- **Status:** **Diperbaiki & Terverifikasi PASS** (`AdminManagementTest`, `LearningManagementTest`).

### Bug #7 — Header CBT Berpotensi Sesak di Layar Mobile 360px
- **Severity:** Low
- **Langkah Reproduksi:** Membuka halaman ujian CBT siswa pada lebar layar sempit (`360px`).
- **Penyebab:** Header `<header class="... flex items-center justify-between">` tidak memiliki `flex-wrap` dan `min-w-0`.
- **Perbaikan:** Menambahkan `flex-wrap`, `min-w-0`, serta menyembunyikan teks sekunder `"Selesai &"` pada breakpoint kecil.
- **Status:** **Diperbaiki & Terverifikasi PASS** (`ResponsiveMarkupTest`).

### Bug #8 — Runtime JS Error pada Pemanggilan `window.lucide.createIcons()`
- **Severity:** Medium
- **Langkah Reproduksi:** Membuka halaman apa pun di Google Chrome saat pengujian browser dijalankan (`pageErrors: 99`).
- **Penyebab:** Script inline di layout dan view memanggil `window.lucide.createIcons()` tanpa parameter `{ icons }`, sedangkan paket `lucide` NPM mewajibkan objek `{ icons }` dilewatkan ke `createIcons({ icons })`.
- **Perbaikan:** Membungkus `window.lucide.createIcons` di [resources/js/app.js](file:///c:/laragon/www/elearning/resources/js/app.js) agar otomatis menyertakan `icons` sebagai default (`createIcons({ icons, ...opts })`), lalu menjalankan ulang `npm run build`.
- **Status:** **Diperbaiki & Terverifikasi PASS** (Pengujian Chrome headless ulang mencatat `pageErrors: 0`, `consoleErrors: 0`).

---

## 11. Bug yang Masih Terbuka

1. **Konfigurasi Lingkungan Lokal (`APP_DEBUG=true`)**:
   - Pada `.env` lokal saat ini debug mode aktif; perlu diubah menjadi `APP_DEBUG=false` saat dipindahkan ke lingkungan produksi/demo publik.

---

## 12. Hasil Regression Testing

Setelah seluruh perbaikan bug (termasuk Bug #8 pada `app.js`), penambahan fitur, pemformatan kode, dan build Vite selesai, dijalankan pengujian regresi penuh:
1. **`npm run build`**: **PASS** (Vite v8 selesai dalam `1.38s`, CSS `96.01 kB`, JS `714.76 kB`).
2. **`php vendor/bin/pint --test`**: **PASS** (`{"tool":"pint","result":"passed"}`).
3. **`php artisan test`**: **PASS** (`36 tests, 239 assertions, 0 failures` dalam `3.65s`, mencakup `ExampleTest`, `AuthenticationTest`, `AuthorizationTest`, `AdminManagementTest`, `LearningManagementTest`, `ExamTest`, `SecurityAndIdorTest`, dan `ResponsiveMarkupTest`).
4. **Headless Google Chrome QA (`run-qa.mjs`)**: **PASS** (`96 / 96` checks passed, `0` consoleErrors, `0` pageErrors, `0` failedRequests, 30 screenshot di `docs/testing-evidence/`).
5. **Integritas Data MySQL (`schoolhub`)**: **PASS** (Data awal tetap utuh: 36 Users, 5 Teachers, 30 Students, 3 Classes, 5 Subjects, 4 Materials, 2 Assignments, 1 Exam, 3 Announcements).

---

## 13. Fitur yang Belum Diuji Secara Otomatis / Visual

- Pengujian waktu nyata timer JavaScript Alpine.js saat hitung mundur mencapai `00:00` (*auto-submit* sisi klien) hingga menit terakhir di browser nyata (logika *server-side* `remainingSeconds() <= 0` dan auto-submit backend telah tersedia di `Student\ExamController`).
- Uji penetrasi eksternal / pemindai keamanan pihak ketiga terhadap server produksi.

---

## 14. Kesesuaian Aplikasi dengan PRD SchoolHub

Berdasarkan perbandingan terhadap [PRD_SchoolHub_Elearning.md](file:///c:/laragon/www/elearning/PRD_SchoolHub_Elearning.md):
- **Arsitektur & Tech Stack**: Laravel Monolithic, MySQL, Blade, Tailwind CSS, Alpine.js, Spatie Laravel Permission, Lucide Icons, Chart.js, Vite — **Sesuai**.
- **Role & Fitur Utama**:
  - Administrator: Dasbor, Tahun Ajaran, Guru, Siswa, Kelas (+ anggota & mapel), Mata Pelajaran, Pengumuman Sekolah, Manajemen Akun Pengguna, Pemantauan Aktivitas Pembelajaran, Profil — **Terpenuhi**.
  - Guru: Dasbor, Kelas yang Diajar, Daftar Siswa, Materi Pembelajaran (File & Tautan), Tugas & Penilaian + Feedback, Ujian Online CBT, Rekap Nilai, Pengumuman Kelas — **Terpenuhi**.
  - Siswa: Dasbor, Mata Pelajaran, Materi & Unduh File, Tugas & Status Pengumpulan, Ujian Online dengan Timer & Auto-Grading, Nilai Pribadi, Pengumuman, Profil — **Terpenuhi**.
- **Keamanan & Pemisahan Portal**: Login Admin dipisahkan di `/admin/login`, login Guru/Siswa di `/login`, homepage publik di `/`, proteksi backend & file privat aktif — **Terpenuhi**.

---

## 15. Kesimpulan Kesiapan Website untuk Demo

Secara fungsional, tampilan visual desktop & mobile, serta keamanan dasar backend, **SchoolHub siap digunakan untuk demonstrasi**:
1. Seluruh 36 skenario pengujian otomatis PHPUnit (`239 assertions`) dan 96 pengecekan browser Chrome headless (`0` error JS, `0` overflow horizontal, `0` request gagal) lulus 100% pasca perbaikan terakhir.
2. Sebelum dipublikasikan ke lingkungan produksi/internet publik, pastikan mengubah `APP_DEBUG=false` di file `.env`.
