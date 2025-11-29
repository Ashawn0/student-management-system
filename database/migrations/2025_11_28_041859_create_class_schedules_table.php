<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('class_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('course_title');
            $table->string('course_code')->nullable();
            $table->string('professor')->nullable();
            $table->string('batch')->nullable();
            $table->string('lecture_type')->default('Lecture');
            $table->integer('student_count')->default(0);
            $table->string('room');
            $table->string('day_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('color_code')->default('#007bff');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_schedules');
    }
};
