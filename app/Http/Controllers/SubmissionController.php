<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function store(Request $request, Assignment $assignment): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'max:30720'],
        ]);

        $course = $assignment->course;
        $user = $request->user();

        $enrolled = $course->students()->where('users.id', $user->id)->exists();

        abort_unless($enrolled || $user->id === $course->instructor_id, 403);

        $path = $request->hasFile('attachment')
            ? $request->file('attachment')->store('submissions', 'public')
            : null;

        $assignment->submissions()->updateOrCreate(
            ['student_id' => $user->id],
            [
                'status' => 'submitted',
                'content' => $data['content'] ?? null,
                'attachment_path' => $path,
                'submitted_at' => now(),
            ]
        );

        return back()->with('status', 'Submission saved.');
    }
}
