<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResourceController extends Controller
{
    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($request->user()->id === $course->instructor_id, 403);

        $data = $request->validate([
            'module_id' => ['nullable', 'exists:modules,id'],
            'type' => ['required', 'in:link,file,video'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'external_url' => ['nullable', 'url'],
            'file' => ['nullable', 'file', 'max:20480'],
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('course-resources', 'public');
        }

        $course->resources()->create([
            'module_id' => $data['module_id'] ?? null,
            'type' => $data['type'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'file_path' => $filePath,
            'external_url' => $data['external_url'] ?? null,
        ]);

        return back()->with('status', 'Resource uploaded.');
    }
}
