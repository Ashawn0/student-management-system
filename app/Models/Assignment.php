<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'module_id',
        'title',
        'instructions',
        'submission_type',
        'max_score',
        'open_at',
        'due_at',
        'close_at',
        'is_group_work',
        'rubric',
    ];

    protected $casts = [
        'open_at' => 'datetime',
        'due_at' => 'datetime',
        'close_at' => 'datetime',
        'is_group_work' => 'boolean',
        'rubric' => 'array',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}
