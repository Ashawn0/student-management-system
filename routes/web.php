<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseEnrollmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscussionPostController;
use App\Http\Controllers\DiscussionThreadController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware(['auth:professor'])->group(function () {
    Route::get('/dashboard/professor', function () {
        $user = Auth::guard('professor')->user();
        $courses = $user->taughtCourses()->withCount(['students', 'assignments'])->latest()->get();
        $totalStudents = \App\Models\CourseEnrollment::whereIn('course_id', $courses->pluck('id'))->count();
        $totalAssignments = $courses->sum('assignments_count');
        $pendingSubmissions = \App\Models\Submission::whereIn('assignment_id', 
            \App\Models\Assignment::whereIn('course_id', $courses->pluck('id'))->pluck('id')
        )->whereNull('graded_at')->count();
        
        return view('dashboard-professor', compact('courses', 'totalStudents', 'totalAssignments', 'pendingSubmissions'));
    })->name('dashboard.professor');
});

Route::middleware(['auth:student'])->group(function () {
    Route::get('/dashboard/student', function () {
        $user = Auth::guard('student')->user();
        $enrolledCourses = $user->courses()->with(['instructor', 'assignments' => function($q) use ($user) {
            $q->with(['submissions' => function($s) use ($user) {
                $s->where('student_id', $user->id);
            }])->where('due_at', '>=', now())->orderBy('due_at');
        }])->get();
        
        $upcomingAssignments = \App\Models\Assignment::whereIn('course_id', $enrolledCourses->pluck('id'))
            ->where('due_at', '>=', now())
            ->orderBy('due_at')
            ->limit(5)
            ->with('course')
            ->get();
        
        return view('dashboard-student', compact('enrolledCourses', 'upcomingAssignments'));
    })->name('dashboard.student');
});

Route::middleware(['auth:professor'])->group(function () {
    Route::get('/schedule/professor', [ScheduleController::class, 'professor'])->name('schedule.professor');
});

Route::middleware(['auth:student'])->group(function () {
    Route::get('/schedule/student', [ScheduleController::class, 'student'])->name('schedule.student');
});

Route::middleware(['auth:professor,student'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('courses', CourseController::class);

    Route::post('courses/join', [CourseEnrollmentController::class, 'join'])->name('courses.join');
    Route::post('courses/{course}/enroll', [CourseEnrollmentController::class, 'store'])
        ->name('courses.enroll');

    Route::post('courses/{course}/modules', [ModuleController::class, 'store'])->name('courses.modules.store');
    Route::post('modules/{module}/lessons', [ModuleController::class, 'storeLesson'])->name('modules.lessons.store');
    Route::post('courses/{course}/resources', [ResourceController::class, 'store'])->name('courses.resources.store');

    Route::post('courses/{course}/assignments', [AssignmentController::class, 'store'])->name('courses.assignments.store');
    Route::post('assignments/{assignment}/submissions', [SubmissionController::class, 'store'])->name('assignments.submissions.store');

    Route::post('courses/{course}/announcements', [AnnouncementController::class, 'store'])->name('courses.announcements.store');

    Route::post('courses/{course}/threads', [DiscussionThreadController::class, 'store'])->name('courses.threads.store');
    Route::post('threads/{thread}/posts', [DiscussionPostController::class, 'store'])->name('threads.posts.store');
});

Route::middleware('auth:professor,student')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


