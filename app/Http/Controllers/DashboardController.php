<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = Auth::guard('professor')->user() ?? Auth::guard('student')->user();

        if (!$user) {
            abort(403, 'Unauthorized action.');
        }

        if ($user->isProfessor()) {
            return redirect()->route('dashboard.professor');
        }

        if ($user->isStudent()) {
            return redirect()->route('dashboard.student');
        }

        abort(403, 'Unauthorized action.');
    }
}
