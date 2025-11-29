<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($request->user()->id === $course->instructor_id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'publish_at' => ['nullable', 'date'],
            'is_pinned' => ['sometimes', 'boolean'],
        ]);

        $course->announcements()->create([
            ...$data,
            'author_id' => $request->user()->id,
            'published_at' => $data['publish_at'] ?? now(),
        ]);

        return back()->with('status', 'Announcement posted.');
    }
}
