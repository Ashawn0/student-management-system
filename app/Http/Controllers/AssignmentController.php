<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($request->user()->id === $course->instructor_id, 403);

        $data = $request->validate([
            'module_id' => ['nullable', 'exists:modules,id'],
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['nullable', 'string'],
            'submission_type' => ['required', 'in:text,upload,both'],
            'max_score' => ['required', 'integer', 'min:1', 'max:1000'],
            'open_at' => ['nullable', 'date'],
            'due_at' => ['nullable', 'date', 'after_or_equal:open_at'],
            'close_at' => ['nullable', 'date', 'after_or_equal:due_at'],
            'is_group_work' => ['sometimes', 'boolean'],
        ]);

        $course->assignments()->create($data);

        return back()->with('status', 'Assignment published.');
    }
}
