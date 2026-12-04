<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\ClassStudent;
use App\Models\ClassSubject;
use App\Models\Exam;
use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\ExamOption;
use App\Models\Grade;
use App\Models\Material;
use App\Models\Question;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Submission;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $teacherRole = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
        $studentRole = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

        // 2. Administrator
        $adminUser = User::create([
            'name' => 'Administrator SchoolHub',
            'email' => 'admin@schoolhub.test',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'is_active' => true,
        ]);
        $adminUser->assignRole($adminRole);

        // 3. Academic Year
        $academicYear = AcademicYear::create([
            'name' => '2025/2026',
            'semester' => 'Ganjil',
            'is_active' => true,
            'start_date' => Carbon::now()->startOfYear()->addMonths(6),
            'end_date' => Carbon::now()->startOfYear()->addMonths(12),
        ]);

        // 4. 5 Teachers
        $teacherData = [
            ['name' => 'Budi Santoso, M.Pd', 'email' => 'guru1@schoolhub.test', 'nip' => '198501012010011001', 'gender' => 'L', 'qualification' => 'M.Pd'],
            ['name' => 'Siti Rahmawati, S.Pd', 'email' => 'guru2@schoolhub.test', 'nip' => '198702022011012002', 'gender' => 'P', 'qualification' => 'S.Pd'],
            ['name' => 'Ahmad Fauzi, M.Kom', 'email' => 'guru3@schoolhub.test', 'nip' => '198803032012011003', 'gender' => 'L', 'qualification' => 'M.Kom'],
            ['name' => 'Dewi Lestari, S.Si', 'email' => 'guru4@schoolhub.test', 'nip' => '199004042014012004', 'gender' => 'P', 'qualification' => 'S.Si'],
            ['name' => 'Rizky Pratama, M.Sc', 'email' => 'guru5@schoolhub.test', 'nip' => '199205052016011005', 'gender' => 'L', 'qualification' => 'M.Sc'],
        ];

        $teachers = [];
        foreach ($teacherData as $idx => $t) {
            $user = User::create([
                'name' => $t['name'],
                'email' => $t['email'],
                'password' => Hash::make('password'),
                'phone' => '08121111222'.($idx + 1),
                'is_active' => true,
            ]);
            $user->assignRole($teacherRole);

            $teachers[] = Teacher::create([
                'user_id' => $user->id,
                'nip' => $t['nip'],
                'gender' => $t['gender'],
                'phone_number' => $user->phone,
                'address' => 'Jl. Pendidikan No. '.($idx + 1).', Kota Pelajar',
                'qualification' => $t['qualification'],
            ]);
        }

        // 5. 5 Subjects
        $subjectsData = [
            ['code' => 'MAT-10', 'name' => 'Matematika', 'description' => 'Mata pelajaran Matematika wajib untuk penalaran logis, aljabar, dan geometri.'],
            ['code' => 'BIN-10', 'name' => 'Bahasa Indonesia', 'description' => 'Pembelajaran literasi, tata bahasa, dan karya sastra Indonesia.'],
            ['code' => 'BIG-10', 'name' => 'Bahasa Inggris', 'description' => 'Penguasaan komunikasi bahasa Inggris lisan dan tulisan.'],
            ['code' => 'FIS-10', 'name' => 'Fisika', 'description' => 'Konsep fisika dasar mekanika, fluida, dan energi.'],
            ['code' => 'BIO-10', 'name' => 'Biologi', 'description' => 'Studi tentang keanekaragaman hayati, sel, dan ekosistem.'],
        ];

        $subjects = [];
        foreach ($subjectsData as $s) {
            $subjects[] = Subject::create($s);
        }

        // 6. 3 Classes
        $classesData = [
            ['name' => 'X MIPA 1', 'grade_level' => '10', 'homeroom' => $teachers[0]->id],
            ['name' => 'XI MIPA 1', 'grade_level' => '11', 'homeroom' => $teachers[1]->id],
            ['name' => 'XII MIPA 1', 'grade_level' => '12', 'homeroom' => $teachers[2]->id],
        ];

        $classes = [];
        foreach ($classesData as $c) {
            $classes[] = SchoolClass::create([
                'academic_year_id' => $academicYear->id,
                'name' => $c['name'],
                'grade_level' => $c['grade_level'],
                'homeroom_teacher_id' => $c['homeroom'],
            ]);
        }

        // Map class to subjects and teachers
        foreach ($classes as $class) {
            foreach ($subjects as $idx => $subject) {
                $teacher = $teachers[$idx % count($teachers)];
                $cs = ClassSubject::create([
                    'class_id' => $class->id,
                    'subject_id' => $subject->id,
                    'teacher_id' => $teacher->id,
                ]);

                TeacherAssignment::create([
                    'teacher_id' => $teacher->id,
                    'class_subject_id' => $cs->id,
                    'academic_year_id' => $academicYear->id,
                    'notes' => 'Pengampu mata pelajaran '.$subject->name,
                ]);
            }
        }

        // 7. 30 Students (10 per class)
        $indonesianNames = [
            'Aditya Pratama', 'Aulia Rahma', 'Bagas Wicaksono', 'Citra Dewi', 'Dimas Anggara',
            'Eka Saputri', 'Fajar Ramadhan', 'Gita Gutawa', 'Hadi Wijaya', 'Indah Permata',
            'Joko Susilo', 'Kartika Putri', 'Lukman Hakim', 'Maya Anggraini', 'Naufal Rizky',
            'Olivia Sari', 'Panji Gumilang', 'Qori Sandioriva', 'Rian Hidayat', 'Salsabila Putri',
            'Taufik Hidayat', 'Umar Wirahadi', 'Vina Panduwinata', 'Wahyu Setiawan', 'Xenia Maharani',
            'Yoga Pratama', 'Zahra Amelia', 'Bambang Irawan', 'Dian Sastrowardoyo', 'Farhan Maulana',
        ];

        $allStudents = [];
        foreach ($indonesianNames as $index => $name) {
            $num = $index + 1;
            $email = "siswa{$num}@schoolhub.test";
            $nis = '2025'.str_pad($num, 4, '0', STR_PAD_LEFT);
            $gender = ($num % 2 == 0) ? 'P' : 'L';

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password'),
                'phone' => '08571234'.str_pad($num, 4, '0', STR_PAD_LEFT),
                'is_active' => true,
            ]);
            $user->assignRole($studentRole);

            $student = Student::create([
                'user_id' => $user->id,
                'nis' => $nis,
                'nisn' => '00987'.str_pad($num, 5, '0', STR_PAD_LEFT),
                'gender' => $gender,
                'date_of_birth' => Carbon::now()->subYears(16)->addDays($num * 10),
                'address' => 'Jl. Mawar No. '.$num.', Lingkungan Sekolah',
                'phone_number' => $user->phone,
                'parent_name' => 'Wali Murid '.$name,
                'parent_phone' => '08129876'.str_pad($num, 4, '0', STR_PAD_LEFT),
            ]);

            $classIndex = intdiv($index, 10); // 0..2
            ClassStudent::create([
                'class_id' => $classes[$classIndex]->id,
                'student_id' => $student->id,
            ]);

            $allStudents[] = $student;
        }

        // 8. Materials
        Material::create([
            'class_id' => $classes[0]->id,
            'subject_id' => $subjects[0]->id, // Matematika
            'teacher_id' => $teachers[0]->id,
            'title' => 'Pengenalan Persamaan Kuadrat & Grafik Parabola',
            'description' => 'Materi pembahasan rumus ABC, pemfaktoran, dan karakteristik kurva parabola fungsi kuadrat.',
            'external_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'file_type' => 'link',
            'published_at' => Carbon::now()->subDays(5),
        ]);

        Material::create([
            'class_id' => $classes[0]->id,
            'subject_id' => $subjects[1]->id, // Bahasa Indonesia
            'teacher_id' => $teachers[1]->id,
            'title' => 'Modul Teks Laporan Hasil Observasi (LHO)',
            'description' => 'Pelajari struktur teks LHO meliputi pernyataan umum, deskripsi bagian, dan deskripsi manfaat.',
            'external_link' => null,
            'file_type' => 'pdf',
            'published_at' => Carbon::now()->subDays(3),
        ]);

        Material::create([
            'class_id' => $classes[0]->id,
            'subject_id' => $subjects[3]->id, // Fisika
            'teacher_id' => $teachers[3]->id,
            'title' => 'Hukum Newton tentang Gerak dan Gravitasi',
            'description' => 'Slide presentasi Hukum I, II, dan III Newton beserta latihan soal penerapan gaya gesek.',
            'external_link' => 'https://khanacademy.org',
            'file_type' => 'link',
            'published_at' => Carbon::now()->subDays(2),
        ]);

        // 9. Assignments & Submissions
        $assignment1 = Assignment::create([
            'class_id' => $classes[0]->id,
            'subject_id' => $subjects[0]->id, // Matematika
            'teacher_id' => $teachers[0]->id,
            'title' => 'Latihan Soal Aljabar & Persamaan Linear',
            'description' => 'Kerjakan 5 soal pemecahan sistem persamaan linear dua variabel (SPLDV) pada buku paket halaman 45.',
            'due_date' => Carbon::now()->addDays(3),
            'max_score' => 100,
            'published_at' => Carbon::now()->subDays(2),
        ]);

        $assignment2 = Assignment::create([
            'class_id' => $classes[0]->id,
            'subject_id' => $subjects[1]->id, // Bahasa Indonesia
            'teacher_id' => $teachers[1]->id,
            'title' => 'Penyusunan Draf Teks Laporan Observasi Lingkungan',
            'description' => 'Buatlah draf teks observasi tentang lingkungan hidup sekitar tempat tinggalmu minimal 3 paragraf.',
            'due_date' => Carbon::now()->subDay(), // Past due
            'max_score' => 100,
            'published_at' => Carbon::now()->subDays(7),
        ]);

        // Submissions for students in class 0 (students 0..9)
        $class0Students = array_slice($allStudents, 0, 10);
        foreach ($class0Students as $idx => $student) {
            // Assignment 1 (Active) - Some submitted, some pending
            if ($idx < 6) {
                Submission::create([
                    'assignment_id' => $assignment1->id,
                    'student_id' => $student->id,
                    'notes' => 'Berikut jawaban latihan aljabar saya, Pak. Mohon bimbingannya.',
                    'submitted_at' => Carbon::now()->subHours(12 - $idx),
                    'status' => 'submitted',
                ]);
            }

            // Assignment 2 (Past due) - All submitted, some graded
            $isLate = ($idx >= 7);
            $sub2 = Submission::create([
                'assignment_id' => $assignment2->id,
                'student_id' => $student->id,
                'notes' => 'Tugas draf teks observasi pohon mangga di halaman rumah.',
                'submitted_at' => $isLate ? Carbon::now()->subHours(5) : Carbon::now()->subDays(2),
                'status' => $idx < 5 ? 'graded' : ($isLate ? 'late' : 'submitted'),
                'score' => $idx < 5 ? (85 + ($idx * 2)) : null,
                'feedback' => $idx < 5 ? 'Analisis observasi sangat baik dan runtut.' : null,
                'graded_by' => $idx < 5 ? $teachers[1]->user_id : null,
                'graded_at' => $idx < 5 ? Carbon::now()->subHours(10) : null,
            ]);

            if ($idx < 5) {
                Grade::create([
                    'student_id' => $student->id,
                    'class_id' => $classes[0]->id,
                    'subject_id' => $subjects[1]->id,
                    'academic_year_id' => $academicYear->id,
                    'type' => 'assignment',
                    'reference_id' => $assignment2->id,
                    'score' => $sub2->score,
                    'weight' => 1.0,
                    'notes' => 'Tugas: '.$assignment2->title,
                ]);
            }
        }

        // 10. Online Exam
        $exam = Exam::create([
            'class_id' => $classes[0]->id,
            'subject_id' => $subjects[0]->id,
            'teacher_id' => $teachers[0]->id,
            'title' => 'Ujian Tengah Semester - Matematika Terapan',
            'description' => 'Ujian online pilihan ganda mencakup materi aljabar, fungsi kuadrat, dan SPLDV. Waktu 60 menit.',
            'start_time' => Carbon::now()->subDays(1),
            'end_time' => Carbon::now()->addDays(5),
            'duration_minutes' => 60,
            'randomize_questions' => true,
            'total_points' => 100.00,
            'is_published' => true,
        ]);

        $examQuestionsData = [
            [
                'text' => 'Berapakah nilai x yang memenuhi persamaan 3x + 5 = 20?',
                'points' => 20,
                'options' => [
                    ['label' => 'A', 'text' => '3', 'is_correct' => false],
                    ['label' => 'B', 'text' => '5', 'is_correct' => true],
                    ['label' => 'C', 'text' => '7', 'is_correct' => false],
                    ['label' => 'D', 'text' => '9', 'is_correct' => false],
                    ['label' => 'E', 'text' => '15', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Bentuk faktor dari x² - 9 adalah...',
                'points' => 20,
                'options' => [
                    ['label' => 'A', 'text' => '(x - 3)(x - 3)', 'is_correct' => false],
                    ['label' => 'B', 'text' => '(x + 9)(x - 1)', 'is_correct' => false],
                    ['label' => 'C', 'text' => '(x - 3)(x + 3)', 'is_correct' => true],
                    ['label' => 'D', 'text' => '(x + 3)(x + 3)', 'is_correct' => false],
                    ['label' => 'E', 'text' => '(x² - 3)', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Akar-akar dari persamaan kuadrat x² - 5x + 6 = 0 adalah...',
                'points' => 20,
                'options' => [
                    ['label' => 'A', 'text' => 'x = 2 dan x = 3', 'is_correct' => true],
                    ['label' => 'B', 'text' => 'x = -2 dan x = -3', 'is_correct' => false],
                    ['label' => 'C', 'text' => 'x = 1 dan x = 6', 'is_correct' => false],
                    ['label' => 'D', 'text' => 'x = -1 dan x = -6', 'is_correct' => false],
                    ['label' => 'E', 'text' => 'x = 3 dan x = 5', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Grafik parabola y = ax² + bx + c akan terbuka ke atas apabila nilai a...',
                'points' => 20,
                'options' => [
                    ['label' => 'A', 'text' => 'a < 0', 'is_correct' => false],
                    ['label' => 'B', 'text' => 'a = 0', 'is_correct' => false],
                    ['label' => 'C', 'text' => 'a > 0', 'is_correct' => true],
                    ['label' => 'D', 'text' => 'a tak terdefinisi', 'is_correct' => false],
                    ['label' => 'E', 'text' => 'a bilangan negatif', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Jika x + y = 10 dan x - y = 4, maka nilai dari x dan y adalah...',
                'points' => 20,
                'options' => [
                    ['label' => 'A', 'text' => 'x = 8, y = 2', 'is_correct' => false],
                    ['label' => 'B', 'text' => 'x = 7, y = 3', 'is_correct' => true],
                    ['label' => 'C', 'text' => 'x = 6, y = 4', 'is_correct' => false],
                    ['label' => 'D', 'text' => 'x = 5, y = 5', 'is_correct' => false],
                    ['label' => 'E', 'text' => 'x = 9, y = 1', 'is_correct' => false],
                ],
            ],
        ];

        $createdQuestions = [];
        foreach ($examQuestionsData as $qIdx => $qData) {
            $question = Question::create([
                'exam_id' => $exam->id,
                'question_text' => $qData['text'],
                'points' => $qData['points'],
                'question_order' => $qIdx + 1,
            ]);

            foreach ($qData['options'] as $opt) {
                ExamOption::create([
                    'question_id' => $question->id,
                    'option_label' => $opt['label'],
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['is_correct'],
                ]);
            }
            $createdQuestions[] = $question;
        }

        // Demo Student Exam Attempt (Student 1 has completed it)
        $attempt = ExamAttempt::create([
            'exam_id' => $exam->id,
            'student_id' => $class0Students[0]->id,
            'started_at' => Carbon::now()->subHours(2),
            'finished_at' => Carbon::now()->subHours(1)->addMinutes(15),
            'score' => 100.00,
            'total_correct' => 5,
            'total_questions' => 5,
            'status' => 'completed',
        ]);

        foreach ($createdQuestions as $q) {
            $correctOption = $q->correctOption();
            ExamAnswer::create([
                'exam_attempt_id' => $attempt->id,
                'question_id' => $q->id,
                'selected_option_id' => $correctOption->id,
                'is_correct' => true,
                'points_earned' => $q->points,
            ]);
        }

        Grade::create([
            'student_id' => $class0Students[0]->id,
            'class_id' => $classes[0]->id,
            'subject_id' => $subjects[0]->id,
            'academic_year_id' => $academicYear->id,
            'type' => 'exam',
            'reference_id' => $exam->id,
            'score' => 100.00,
            'weight' => 2.0,
            'notes' => 'Ujian: '.$exam->title,
        ]);

        // 11. Announcements
        Announcement::create([
            'user_id' => $adminUser->id,
            'title' => 'Selamat Datang di Portal Pembelajaran Digital SchoolHub',
            'content' => 'Kepada seluruh Guru dan Siswa, selamat memulai kegiatan belajar mengajar semester ganjil tahun ajaran 2025/2026. Mohon periksa kelas dan jadwal masing-masing.',
            'target_role' => 'all',
            'published_at' => Carbon::now()->subDays(4),
        ]);

        Announcement::create([
            'user_id' => $adminUser->id,
            'title' => 'Sosialisasi Ujian Online & Integritas Akademik',
            'content' => 'Diingatkan kepada seluruh siswa untuk menjaga kejujuran saat mengikuti ujian online. Sistem mencatat waktu pengerjaan dan log aktivitas pengerjaan.',
            'target_role' => 'student',
            'published_at' => Carbon::now()->subDays(2),
        ]);

        Announcement::create([
            'user_id' => $teachers[0]->user_id,
            'title' => 'Pengingat Batas Pengumpulan Tugas Aljabar Kelas X MIPA 1',
            'content' => 'Bagi siswa X MIPA 1 yang belum mengunggah lembar jawaban tugas Aljabar, batas waktu adalah 3 hari ke depan. Silakan konsultasi jika ada kendala pemahaman.',
            'target_role' => 'student',
            'class_id' => $classes[0]->id,
            'published_at' => Carbon::now()->subHours(8),
        ]);
    }
}
