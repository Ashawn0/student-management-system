<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DiscussionThreadController extends Controller
{
    public function store(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'module_id' => ['nullable', 'exists:modules,id'],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        $user = $request->user();
        $enrolled = $course->students()->where('users.id', $user->id)->exists();
        abort_unless($enrolled || $user->id === $course->instructor_id, 403);

        $course->discussionThreads()->create([
            ...$data,
            'author_id' => $user->id,
            'last_activity_at' => now(),
        ]);

        return back()->with('status', 'Discussion started.');
    }
}
