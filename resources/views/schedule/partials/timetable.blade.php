{{-- Timetable Partial View --}}
<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th style="width: 100px;">Time</th>
                @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                    <th class="text-center">{{ $day }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($timeSlots as $slot)
                @php
                    [$startTime, $endTime] = explode('-', $slot);
                @endphp
                <tr>
                    <td class="fw-semibold text-muted small">{{ $slot }}</td>
                    @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                        <td class="p-2">
                            @php
                                $daySchedules = $schedules[$day] ?? collect();
                                $classInSlot = $daySchedules->first(function($schedule) use ($startTime, $endTime) {
                                    $scheduleStart = \Carbon\Carbon::parse($schedule->start_time)->format('H:i');
                                    $scheduleEnd = \Carbon\Carbon::parse($schedule->end_time)->format('H:i');
                                    return $scheduleStart === $startTime && $scheduleEnd === $endTime;
                                });
                            @endphp
                            
                            @if($classInSlot)
                                @php
                                    $isCurrentClass = app(\App\Services\ScheduleService::class)->isCurrentClass($classInSlot);
                                @endphp
                                <div class="card border-0 h-100 {{ $isCurrentClass ? 'shadow' : '' }}" 
                                     style="background-color: {{ $classInSlot->color_code }}20; border-left: 4px solid {{ $classInSlot->color_code }} !important;">
                                    <div class="card-body p-2">
                                        <h6 class="card-title mb-1 fw-bold small" style="color: {{ $classInSlot->color_code }};">
                                            {{ $classInSlot->course_title }}
                                            @if($isCurrentClass)
                                                <span class="badge bg-success badge-sm ms-1">Live</span>
                                            @endif
                                        </h6>
                                        @if($classInSlot->professor)
                                            <p class="card-text text-muted mb-1 small">
                                                <i class="bi bi-person"></i> {{ $classInSlot->professor }}
                                            </p>
                                        @endif
                                        <p class="card-text text-muted mb-1 small">
                                            <i class="bi bi-door-open"></i> {{ $classInSlot->room }}
                                        </p>
                                        <p class="card-text mb-0">
                                            <span class="badge" style="background-color: {{ $classInSlot->color_code }};">
                                                {{ $classInSlot->lecture_type }}
                                            </span>
                                            @if($classInSlot->student_count > 0)
                                                <span class="badge bg-secondary ms-1">
                                                    {{ $classInSlot->student_count }} students
                                                </span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            @else
                                {{-- Empty slot --}}
                                <div class="text-center text-muted small py-3">
                                    <i class="bi bi-dash"></i>
                                </div>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Special Wednesday KIIP Class Notice --}}
@php
    $kiipClass = ($schedules['Wednesday'] ?? collect())->first(function($schedule) {
        return $schedule->course_title === 'KIIP Class';
    });
@endphp

@if($kiipClass)
    <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
        <div>
            <strong>{{ $kiipClass->course_title }}</strong> - All day Wednesday
        </div>
    </div>
@endif
