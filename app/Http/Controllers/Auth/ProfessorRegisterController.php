<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class ProfessorRegisterController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register-professor');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'faculty' => ['required', 'string', 'max:255'], // Added faculty field as per requirements
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'professor',
            'faculty' => $request->faculty,
        ]);

        // Wait, I missed the "Faculty/department" and "Student ID" in the DB requirements.
        // "2. Required Database Changes" ONLY says "Add a role column".
        // But "3. Separate Registration Pages" lists these fields.
        // I should probably check if I should add them.
        // "Student ID" is usually important.
        // I'll add a migration for `faculty` and `student_id` to be safe and correct.
        
        event(new Registered($user));

        Auth::guard('professor')->login($user);

        return redirect(route('dashboard.professor', absolute: false));
    }
}
