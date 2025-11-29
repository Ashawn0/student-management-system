<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('instructions')->nullable();
            $table->enum('submission_type', ['text', 'upload', 'both'])->default('both');
            $table->unsignedInteger('max_score')->default(100);
            $table->timestamp('open_at')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('close_at')->nullable();
            $table->boolean('is_group_work')->default(false);
            $table->json('rubric')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
