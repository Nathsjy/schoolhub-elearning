<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengerjaan Ujian: {{ $exam->title }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full text-slate-800" x-data="examApp({{ $remainingSeconds }}, '{{ route('student.exams.save-answer', $exam) }}', '{{ route('student.exams.finish', $exam) }}')">
    <!-- Top Sticky Bar with Timer -->
    <header class="sticky top-0 z-40 bg-slate-900 text-white shadow-md px-3 sm:px-8 py-3 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0 flex-1">
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-xs sm:text-sm text-white shadow-xs shrink-0">
                CBT
            </div>
            <div class="min-w-0">
                <h1 class="text-xs sm:text-sm font-bold truncate">{{ $exam->title }}</h1>
                <p class="text-[11px] text-slate-400 truncate">{{ $exam->subject->name }} • {{ $exam->schoolClass->name }}</p>
            </div>
        </div>

        <!-- Real-time Timer Badge -->
        <div class="flex items-center gap-2 shrink-0">
            <div class="flex items-center gap-1.5 px-2.5 sm:px-3.5 py-1.5 rounded-xl border border-rose-500/40 bg-rose-500/10 text-rose-300 font-mono font-bold text-xs sm:text-sm tracking-wider">
                <i data-lucide="timer" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-rose-400 animate-pulse"></i>
                <span x-text="formatTime(timeLeft)">--:--</span>
            </div>

            <button type="button" @click="confirmSubmit()" class="px-3 sm:px-4 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Selesai &amp;</span>
                <span>Kumpulkan</span>
            </button>
        </div>
    </header>

    <!-- Main Exam Layout -->
    <main class="max-w-5xl mx-auto p-4 sm:p-6">
        <form id="examForm" method="POST" action="{{ route('student.exams.finish', $exam) }}" class="space-y-6">
            @csrf

            <!-- Questions Container -->
            <div class="space-y-6">
                @foreach($questions as $idx => $question)
                    @php
                        $savedAnswer = $answers->get($question->id);
                        $selectedOptId = $savedAnswer?->selected_option_id;
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs" id="question-box-{{ $question->id }}">
                        <div class="flex items-start justify-between gap-4 mb-4 pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-xl bg-indigo-600 text-white font-bold text-sm flex items-center justify-center shadow-xs">
                                    {{ $idx + 1 }}
                                </span>
                                <span class="text-xs font-semibold text-slate-500">Soal Nomor {{ $idx + 1 }} dari {{ $questions->count() }}</span>
                            </div>
                            <span class="text-xs font-semibold text-slate-400">Poin: {{ $question->points }}</span>
                        </div>

                        <!-- Question Text -->
                        <div class="text-sm sm:text-base font-semibold text-slate-900 mb-5 leading-relaxed whitespace-pre-line">
                            {{ $question->question_text }}
                        </div>

                        <!-- Multiple Choice Options -->
                        <div class="space-y-3">
                            @foreach($question->options as $opt)
                                <label class="flex items-center gap-3.5 p-3.5 rounded-xl border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/30 transition cursor-pointer select-none group has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/60 has-[:checked]:text-indigo-950">
                                    <input type="radio" 
                                           name="answers[{{ $question->id }}]" 
                                           value="{{ $opt->id }}"
                                           {{ $selectedOptId == $opt->id ? 'checked' : '' }}
                                           @change="saveAnswer({{ $question->id }}, {{ $opt->id }})"
                                           class="w-4 h-4 text-indigo-600 border-slate-300 focus:ring-indigo-500">
                                    <span class="w-6 h-6 rounded-lg bg-slate-100 group-has-[:checked]:bg-indigo-600 group-has-[:checked]:text-white font-bold text-xs flex items-center justify-center transition">
                                        {{ $opt->option_label }}
                                    </span>
                                    <span class="text-xs sm:text-sm font-medium flex-1">
                                        {{ $opt->option_text }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Bottom Finish Action Button -->
            <div class="p-6 bg-white rounded-2xl border border-slate-200 text-center shadow-xs">
                <p class="text-xs text-slate-500 mb-3">Pastikan Anda telah memeriksa seluruh jawaban sebelum mengumpulkan.</p>
                <button type="button" @click="confirmSubmit()" class="px-8 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-md shadow-indigo-600/25 transition inline-flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Kumpulkan & Selesaikan Ujian</span>
                </button>
            </div>
        </form>
    </main>

    <script>
        function examApp(initialSeconds, saveUrl, finishUrl) {
            return {
                timeLeft: initialSeconds,
                timerInterval: null,
                init() {
                    this.startTimer();
                },
                startTimer() {
                    this.timerInterval = setInterval(() => {
                        if (this.timeLeft > 0) {
                            this.timeLeft--;
                        } else {
                            clearInterval(this.timerInterval);
                            this.autoSubmit();
                        }
                    }, 1000);
                },
                formatTime(totalSec) {
                    const m = Math.floor(totalSec / 60);
                    const s = totalSec % 60;
                    return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                },
                async saveAnswer(questionId, optionId) {
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        await fetch(saveUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                question_id: questionId,
                                option_id: optionId
                            })
                        });
                    } catch (e) {
                        console.error('Auto save error:', e);
                    }
                },
                confirmSubmit() {
                    if (confirm('Apakah Anda yakin ingin menyelesaikan dan mengumpulkan ujian ini sekarang?')) {
                        clearInterval(this.timerInterval);
                        document.getElementById('examForm').submit();
                    }
                },
                autoSubmit() {
                    alert('Waktu ujian telah habis! Jawaban Anda akan otomatis dikumpulkan.');
                    document.getElementById('examForm').submit();
                }
            };
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
</body>
</html>

