<?php

namespace App\Http\Controllers;

use App\Models\DiscussionPost;
use App\Models\DiscussionThread;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DiscussionPostController extends Controller
{
    public function store(Request $request, DiscussionThread $thread): RedirectResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string'],
            'parent_id' => ['nullable', 'exists:discussion_posts,id'],
        ]);

        $user = $request->user();
        $course = $thread->course;
        $enrolled = $course->students()->where('users.id', $user->id)->exists();
        abort_unless($enrolled || $user->id === $course->instructor_id, 403);

        $thread->posts()->create([
            'body' => $data['body'],
            'author_id' => $user->id,
            'parent_id' => $data['parent_id'] ?? null,
        ]);

        $thread->update(['last_activity_at' => now()]);

        return back()->with('status', 'Reply added.');
    }
}
