<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 fw-bold text-dark mb-0">
                <i class="bi bi-calendar-week me-2"></i>
                {{ __('My Class Schedule') }}
            </h2>
            <div>
                <span class="badge bg-primary">Spring 2022</span>
            </div>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-12">
            {{-- Welcome Card --}}
            <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                <div>
                    <strong>Welcome to your class schedule!</strong> 
                    Classes highlighted with a <span class="badge bg-success">Live</span> badge are currently in session.
                </div>
            </div>

            {{-- Timetable Card --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Weekly Timetable</h5>
                    <p class="text-muted small mb-0">Your classes for this semester</p>
                </div>
                <div class="card-body">
                    @include('schedule.partials.timetable', ['schedules' => $schedules, 'timeSlots' => $timeSlots])
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-book text-primary fs-1 mb-2"></i>
                    <h3 class="fw-bold mb-0">5</h3>
                    <p class="text-muted small mb-0">Total Courses</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-clock text-success fs-1 mb-2"></i>
                    <h3 class="fw-bold mb-0">18</h3>
                    <p class="text-muted small mb-0">Hours/Week</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-people text-info fs-1 mb-2"></i>
                    <h3 class="fw-bold mb-0">4</h3>
                    <p class="text-muted small mb-0">Professors</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-door-open text-warning fs-1 mb-2"></i>
                    <h3 class="fw-bold mb-0">1322/Lab2</h3>
                    <p class="text-muted small mb-0">Main Room</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
