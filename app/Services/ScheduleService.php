<?php

namespace App\Services;

use App\Models\ClassSchedule;
use Carbon\Carbon;

class ScheduleService
{
    /**
     * Get schedules grouped by day of week
     */
    public function getSchedulesByDay(?string $batch = null): array
    {
        $query = ClassSchedule::query()->orderBy('start_time');

        if ($batch) {
            $query->where(function ($q) use ($batch) {
                $q->where('batch', 'like', "%{$batch}%")
                  ->orWhere('batch', 'All Students')
                  ->orWhereNull('batch');
            });
        }

        $schedules = $query->get();

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $grouped = [];

        foreach ($days as $day) {
            $grouped[$day] = $schedules->where('day_of_week', $day)->values();
        }

        return $grouped;
    }

    /**
     * Get all unique time slots
     */
    public function getTimeSlots(): array
    {
        return [
            '09:00-09:50',
            '10:00-10:50',
            '11:00-11:50',
            '12:00-12:50',
            '13:00-13:50',
        ];
    }

    /**
     * Check if a class is currently active
     */
    public function isCurrentClass(ClassSchedule $schedule): bool
    {
        $now = Carbon::now();
        $currentDay = $now->format('l'); // Monday, Tuesday, etc.
        $currentTime = $now->format('H:i');

        if ($schedule->day_of_week !== $currentDay) {
            return false;
        }

        $startTime = Carbon::parse($schedule->start_time)->format('H:i');
        $endTime = Carbon::parse($schedule->end_time)->format('H:i');

        return $currentTime >= $startTime && $currentTime <= $endTime;
    }

    /**
     * Get schedule for a specific professor
     */
    public function getScheduleByProfessor(string $professor): array
    {
        $schedules = ClassSchedule::where('professor', $professor)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return $this->groupByDay($schedules);
    }

    /**
     * Group schedules by day
     */
    private function groupByDay($schedules): array
    {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $grouped = [];

        foreach ($days as $day) {
            $grouped[$day] = $schedules->where('day_of_week', $day)->values();
        }

        return $grouped;
    }
}
