<?php

namespace App\Http\Controllers;

use App\Services\ScheduleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    protected $scheduleService;

    public function __construct(ScheduleService $scheduleService)
    {
        $this->scheduleService = $scheduleService;
    }

    /**
     * Display schedule index (redirects based on role)
     */
    public function index()
    {
        $user = Auth::guard('professor')->user() ?? Auth::guard('student')->user();

        if (!$user) {
            abort(403);
        }

        if ($user->isProfessor()) {
            return redirect()->route('schedule.professor');
        }

        return redirect()->route('schedule.student');
    }

    /**
     * Display professor schedule view
     */
    public function professor()
    {
        $schedules = $this->scheduleService->getSchedulesByDay();
        $timeSlots = $this->scheduleService->getTimeSlots();

        return view('schedule.professor', compact('schedules', 'timeSlots'));
    }

    /**
     * Display student schedule view
     */
    public function student()
    {
        $user = Auth::guard('student')->user();
        
        // Get student's batch (you may need to adjust this based on your User model)
        $batch = 'Spring 2022'; // Default or get from user profile
        
        $schedules = $this->scheduleService->getSchedulesByDay($batch);
        $timeSlots = $this->scheduleService->getTimeSlots();

        return view('schedule.student', compact('schedules', 'timeSlots'));
    }
}
