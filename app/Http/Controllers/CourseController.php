<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('courses.index', [
            'teachingCourses' => $user->isInstructor()
                ? $user->taughtCourses()->withCount('students')->latest()->paginate(6, ['*'], 'teaching')
                : null,
            'enrolledCourses' => $user->courses()->with('instructor')->withCount('assignments')->paginate(9, ['*'], 'enrolled'),
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isInstructor(), 403);

        return view('courses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isInstructor(), 403);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:courses,code'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'term' => ['nullable', 'string', 'max:80'],
            'credits' => ['nullable', 'integer', 'min:0', 'max:10'],
            'visibility' => ['required', 'in:private,institution,public'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $course = Course::create([
            ...$validated,
            'instructor_id' => $request->user()->id,
            'enrollment_code' => Str::upper(Str::random(8)),
        ]);

        return redirect()->route('courses.show', $course)->with('status', 'Course created successfully.');
    }

    public function show(Request $request, Course $course): View
    {
        $user = $request->user();

        $course->load([
            'instructor',
            'modules.lessons',
            'resources' => fn ($query) => $query->latest(),
            'assignments' => fn ($query) => $query->with([
                'submissions' => fn ($submissions) => $submissions->where('student_id', $user->id),
            ])->orderByDesc('due_at'),
            'announcements' => fn ($query) => $query->latest()->take(5),
            'discussionThreads' => fn ($query) => $query->with(['author', 'posts' => fn ($posts) => $posts->latest()->take(5)])->latest('last_activity_at'),
            'students' => fn ($query) => $query->select('users.id', 'name'),
        ]);

        $isInstructor = $user->id === $course->instructor_id;
        $isEnrolled = $isInstructor || $course->students->contains(fn ($student) => $student->id === $user->id);

        abort_unless($isEnrolled || $course->visibility === 'public', 403);

        return view('courses.show', [
            'course' => $course,
            'isInstructor' => $isInstructor,
        ]);
    }

    public function edit(Request $request, Course $course): View
    {
        abort_unless($request->user()->id === $course->instructor_id, 403);

        return view('courses.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        abort_unless($request->user()->id === $course->instructor_id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'term' => ['nullable', 'string', 'max:80'],
            'credits' => ['nullable', 'integer', 'min:0', 'max:10'],
            'visibility' => ['required', 'in:private,institution,public'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'status' => ['required', 'in:draft,published,archived'],
        ]);

        $course->update($validated);

        return redirect()->route('courses.show', $course)->with('status', 'Course updated.');
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        abort_unless($request->user()->id === $course->instructor_id, 403);

        $course->delete();

        return redirect()->route('courses.index')->with('status', 'Course archived.');
    }
}
