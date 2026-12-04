<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\ExamOption;
use App\Models\Grade;
use App\Models\Question;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(): View
    {
        $student = Auth::user()->student;
        abort_if(! $student, 403, 'Profil siswa tidak ditemukan.');

        $currentClass = $student->currentClass();

        if (! $currentClass) {
            $exams = collect();
            $attempts = collect();

            return view('student.exams.index', compact('exams', 'attempts', 'currentClass'));
        }

        $exams = Exam::where('class_id', $currentClass->id)
            ->where('is_published', true)
            ->with(['subject', 'teacher.user'])
            ->withCount('questions')
            ->latest('start_time')
            ->get();

        $attempts = ExamAttempt::where('student_id', $student->id)->get()->keyBy('exam_id');

        return view('student.exams.index', compact('exams', 'attempts', 'currentClass'));
    }

    public function show(Exam $exam): View|RedirectResponse
    {
        $student = Auth::user()->student;
        $currentClass = $student?->currentClass();

        if (! $student || ! $currentClass || $exam->class_id != $currentClass->id || ! $exam->is_published) {
            abort(403, 'Ujian ini tidak tersedia untuk Anda.');
        }

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        if ($attempt && $attempt->status !== 'in_progress') {
            return redirect()->route('student.exams.result', $exam);
        }

        $exam->load(['subject', 'teacher.user'])->loadCount('questions');

        return view('student.exams.show', compact('exam', 'attempt'));
    }

    public function start(Exam $exam): RedirectResponse
    {
        $student = Auth::user()->student;
        $currentClass = $student?->currentClass();

        if (! $student || ! $currentClass || $exam->class_id != $currentClass->id || ! $exam->is_published) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($exam->questions()->count() === 0) {
            return back()->with('error', 'Ujian ini belum memiliki butir soal.');
        }

        if (now()->isBefore($exam->start_time)) {
            return back()->with('error', 'Ujian belum dibuka.');
        }

        if (now()->isAfter($exam->end_time)) {
            return back()->with('error', 'Jadwal pelaksanaan ujian telah berakhir.');
        }

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        if ($attempt) {
            if ($attempt->status !== 'in_progress') {
                return redirect()->route('student.exams.result', $exam);
            }

            if ($attempt->remainingSeconds() <= 0) {
                return $this->autoSubmitExpired($attempt);
            }
        } else {
            $attempt = ExamAttempt::create([
                'exam_id' => $exam->id,
                'student_id' => $student->id,
                'started_at' => now(),
                'status' => 'in_progress',
                'total_questions' => $exam->questions()->count(),
            ]);
        }

        return redirect()->route('student.exams.take', $exam);
    }

    public function take(Exam $exam): View|RedirectResponse
    {
        $student = Auth::user()->student;
        $currentClass = $student?->currentClass();

        if (! $student || ! $currentClass || $exam->class_id != $currentClass->id || ! $exam->is_published) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        if (! $attempt || $attempt->status !== 'in_progress') {
            return redirect()->route('student.exams.show', $exam);
        }

        $remainingSeconds = $attempt->remainingSeconds();
        if ($remainingSeconds <= 0) {
            return $this->autoSubmitExpired($attempt);
        }

        $questionsQuery = $exam->questions()->with('options');
        if ($exam->randomize_questions) {
            $questions = $questionsQuery->inRandomOrder(crc32($student->id.'-'.$exam->id))->get();
        } else {
            $questions = $questionsQuery->orderBy('question_order')->get();
        }

        $answers = ExamAnswer::where('exam_attempt_id', $attempt->id)->get()->keyBy('question_id');

        return view('student.exams.take', compact('exam', 'attempt', 'questions', 'answers', 'remainingSeconds'));
    }

    public function saveAnswer(Request $request, Exam $exam): JsonResponse
    {
        $student = Auth::user()->student;
        if (! $student) {
            return response()->json(['error' => 'Profil siswa tidak valid.'], 403);
        }

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->where('status', 'in_progress')
            ->first();

        if (! $attempt) {
            return response()->json(['error' => 'Sesi ujian tidak aktif.'], 403);
        }

        if ($attempt->remainingSeconds() <= 0) {
            return response()->json(['error' => 'Waktu ujian telah habis.'], 400);
        }

        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'option_id' => ['required', 'integer'],
        ]);

        // Verify question belongs strictly to THIS exam
        $question = Question::where('id', $validated['question_id'])
            ->where('exam_id', $exam->id)
            ->first();

        if (! $question) {
            return response()->json(['error' => 'Soal tidak terdaftar dalam ujian ini.'], 422);
        }

        $option = ExamOption::where('id', $validated['option_id'])
            ->where('question_id', $question->id)
            ->first();

        if (! $option) {
            return response()->json(['error' => 'Pilihan jawaban tidak valid.'], 422);
        }

        $isCorrect = $option->is_correct;
        $pointsEarned = $isCorrect ? $question->points : 0;

        ExamAnswer::updateOrCreate(
            [
                'exam_attempt_id' => $attempt->id,
                'question_id' => $question->id,
            ],
            [
                'selected_option_id' => $option->id,
                'is_correct' => $isCorrect,
                'points_earned' => $pointsEarned,
            ]
        );

        return response()->json(['success' => true]);
    }

    public function finish(Request $request, Exam $exam): RedirectResponse
    {
        $student = Auth::user()->student;
        abort_if(! $student, 403, 'Profil siswa tidak ditemukan.');

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->where('status', 'in_progress')
            ->first();

        if (! $attempt) {
            return redirect()->route('student.exams.result', $exam);
        }

        if ($request->has('answers') && is_array($request->answers)) {
            $validQuestionIds = $exam->questions()->pluck('id')->toArray();

            foreach ($request->answers as $questionId => $optionId) {
                if (! in_array((int) $questionId, $validQuestionIds, true)) {
                    continue;
                }

                $option = ExamOption::where('id', $optionId)
                    ->where('question_id', $questionId)
                    ->first();

                if ($option) {
                    ExamAnswer::updateOrCreate(
                        [
                            'exam_attempt_id' => $attempt->id,
                            'question_id' => $questionId,
                        ],
                        [
                            'selected_option_id' => $option->id,
                            'is_correct' => $option->is_correct,
                            'points_earned' => $option->is_correct ? $option->question->points : 0,
                        ]
                    );
                }
            }
        }

        $this->computeAttemptResult($attempt, 'completed');

        return redirect()->route('student.exams.result', $exam)->with('success', 'Ujian telah selesai dikerjakan!');
    }

    public function result(Exam $exam): View
    {
        $student = Auth::user()->student;
        abort_if(! $student, 403, 'Profil siswa tidak ditemukan.');

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        $exam->load(['subject', 'teacher.user']);
        $answers = ExamAnswer::where('exam_attempt_id', $attempt->id)
            ->with(['question.options', 'selectedOption'])
            ->get();

        return view('student.exams.result', compact('exam', 'attempt', 'answers'));
    }

    protected function autoSubmitExpired(ExamAttempt $attempt): RedirectResponse
    {
        $this->computeAttemptResult($attempt, 'timed_out');

        return redirect()->route('student.exams.result', $attempt->exam)->with('error', 'Waktu ujian telah berakhir dan jawaban Anda otomatis disimpan.');
    }

    protected function computeAttemptResult(ExamAttempt $attempt, string $status): void
    {
        DB::transaction(function () use ($attempt, $status) {
            $answers = ExamAnswer::where('exam_attempt_id', $attempt->id)->get();
            $totalPointsEarned = $answers->sum('points_earned');
            $totalCorrect = $answers->where('is_correct', true)->count();
            $totalQuestions = $attempt->exam->questions()->count();

            $maxPoints = (float) $attempt->exam->questions()->sum('points');
            $finalScore = $maxPoints > 0 ? ($totalPointsEarned / $maxPoints) * 100 : 0;

            $attempt->update([
                'status' => $status,
                'finished_at' => now(),
                'score' => round($finalScore, 2),
                'total_correct' => $totalCorrect,
                'total_questions' => $totalQuestions,
            ]);

            Grade::updateOrCreate(
                [
                    'student_id' => $attempt->student_id,
                    'class_id' => $attempt->exam->class_id,
                    'subject_id' => $attempt->exam->subject_id,
                    'type' => 'exam',
                    'reference_id' => $attempt->exam_id,
                ],
                [
                    'academic_year_id' => $attempt->exam->schoolClass->academic_year_id,
                    'score' => round($finalScore, 2),
                    'weight' => 2.0,
                    'notes' => 'Ujian: '.$attempt->exam->title,
                ]
            );
        });
    }
}
