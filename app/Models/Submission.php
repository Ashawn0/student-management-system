<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'student_id',
        'status',
        'content',
        'attachment_path',
        'score',
        'feedback',
        'submitted_at',
        'graded_at',
        'grader_id',
        'rubric_scores',
    ];

    protected $casts = [
        'score' => 'float',
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime',
        'rubric_scores' => 'array',
    ];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function grader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'grader_id');
    }
}
