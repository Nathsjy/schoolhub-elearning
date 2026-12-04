<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'student_id',
        'started_at',
        'finished_at',
        'score',
        'total_correct',
        'total_questions',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'score' => 'decimal:2',
            'total_correct' => 'integer',
            'total_questions' => 'integer',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class);
    }

    public function remainingSeconds(): int
    {
        $durationSeconds = $this->exam->duration_minutes * 60;
        $elapsed = now()->diffInSeconds($this->started_at, false);
        // Note diffInSeconds from started_at to now
        $actualElapsed = abs(now()->getTimestamp() - $this->started_at->getTimestamp());
        $remaining = $durationSeconds - $actualElapsed;

        return max(0, $remaining);
    }
}
