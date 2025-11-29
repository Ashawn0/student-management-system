<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_title',
        'course_code',
        'professor',
        'batch',
        'lecture_type',
        'student_count',
        'room',
        'day_of_week',
        'start_time',
        'end_time',
        'color_code',
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];
}
