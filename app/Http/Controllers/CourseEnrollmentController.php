<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CourseEnrollmentController extends Controller
{
    public function join(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'enrollment_code' => ['required', 'string'],
        ]);

        $course = Course::where('enrollment_code', strtoupper($data['enrollment_code']))->firstOrFail();

        $alreadyEnrolled = CourseEnrollment::where('course_id', $course->id)
            ->where('user_id', $request->user()->id)
            ->exists();

        if ($alreadyEnrolled) {
            return back()->with('status', 'You are already enrolled in this course.');
        }

        CourseEnrollment::create([
            'course_id' => $course->id,
            'user_id' => $request->user()->id,
            'role' => 'student',
            'status' => 'active',
            'joined_at' => now(),
        ]);

        return redirect()->route('courses.show', $course)->with('status', 'Enrolled successfully.');
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($request->user()->id === $course->instructor_id, 403);

        $data = $request->validate([
            'email' => ['required', 'email'],
            'role' => ['required', 'in:student,ta'],
        ]);

        $member = User::where('email', $data['email'])->firstOrFail();

        CourseEnrollment::updateOrCreate(
            ['course_id' => $course->id, 'user_id' => $member->id],
            ['role' => $data['role'], 'status' => 'active', 'joined_at' => now()]
        );

        return back()->with('status', 'Participant added to the course.');
    }
}
