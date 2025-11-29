<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 fw-bold text-dark mb-0">
                <i class="bi bi-calendar-week me-2"></i>
                {{ __('Class Schedule - Professor View') }}
            </h2>
            <div>
                <span class="badge bg-primary">Full Department Schedule</span>
            </div>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Weekly Timetable</h5>
                    <p class="text-muted small mb-0">All classes for Spring 2022 & Fall 2022 batches</p>
                </div>
                <div class="card-body">
                    @include('schedule.partials.timetable', ['schedules' => $schedules, 'timeSlots' => $timeSlots])
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Legend</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="me-2" style="width: 20px; height: 20px; background-color: #007bff; border-radius: 3px;"></div>
                                <span>Career Training & Workshop</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="me-2" style="width: 20px; height: 20px; background-color: #0056b3; border-radius: 3px;"></div>
                                <span>Advanced Web Technology</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="me-2" style="width: 20px; height: 20px; background-color: #17a2b8; border-radius: 3px;"></div>
                                <span>Data Science</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="me-2" style="width: 20px; height: 20px; background-color: #6610f2; border-radius: 3px;"></div>
                                <span>Ethical Hacking</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="me-2" style="width: 20px; height: 20px; background-color: #20c997; border-radius: 3px;"></div>
                                <span>Smart Computing Project</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="me-2" style="width: 20px; height: 20px; background-color: #dc3545; border-radius: 3px;"></div>
                                <span>KIIP Class (All Day Wednesday)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
