<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($request->user()->id === $course->instructor_id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'publish_at' => ['nullable', 'date'],
        ]);

        $position = ($course->modules()->max('position') ?? 0) + 1;

        $course->modules()->create([
            ...$data,
            'position' => $position,
        ]);

        return back()->with('status', 'Module created.');
    }

    public function storeLesson(Request $request, Module $module): RedirectResponse
    {
        abort_unless($request->user()->id === $module->course->instructor_id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'publish_at' => ['nullable', 'date'],
        ]);

        $module->lessons()->create($data);

        return back()->with('status', 'Lesson added.');
    }
}
