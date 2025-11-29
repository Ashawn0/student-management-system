<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold text-dark mb-0">
            {{ __('Student Dashboard') }}
        </h2>
    </x-slot>

    <div class="row g-4">
        {{-- Profile Summary --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px; font-size: 2rem;">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                    <h5 class="fw-bold">{{ Auth::user()->name }}</h5>
                    <p class="text-muted mb-1">{{ Auth::user()->email }}</p>
                    <p class="text-muted small">{{ Auth::user()->student_id ?? 'No Student ID' }}</p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary mt-2">Edit Profile</a>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Upcoming Deadlines</h5>
                </div>
                @if($upcomingAssignments->isEmpty())
                    <div class="card-body text-center py-4">
                        <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                        <p class="text-muted mt-2 mb-0">No upcoming deadlines</p>
                    </div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($upcomingAssignments as $assignment)
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="mb-0">
                                        <a href="{{ route('courses.show', $assignment->course) }}" class="text-decoration-none">
                                            {{ $assignment->title }}
                                        </a>
                                    </h6>
                                    <span class="badge {{ $assignment->due_at->diffInDays() <= 1 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                        {{ $assignment->due_at->diffForHumans() }}
                                    </span>
                                </div>
                                <small class="text-muted">{{ $assignment->course->title }}</small><br>
                                <small class="text-muted">Due: {{ $assignment->due_at->format('M d, Y h:i A') }}</small>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        {{-- Main Content --}}
        <div class="col-md-8">
            {{-- My Courses --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">My Courses</h5>
                    <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    @if($enrolledCourses->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">You haven't enrolled in any courses yet.</p>
                            <a href="{{ route('courses.index') }}" class="btn btn-primary">
                                <i class="bi bi-search"></i> Browse Courses
                            </a>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($enrolledCourses->take(4) as $course)
                                <div class="col-md-6">
                                    <div class="card h-100 border">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold">
                                                <a href="{{ route('courses.show', $course) }}" class="text-decoration-none text-dark">
                                                    {{ $course->title }}
                                                </a>
                                            </h6>
                                            <p class="text-muted small mb-2">{{ $course->code }}</p>
                                            <p class="text-muted small mb-2">
                                                <i class="bi bi-person"></i> {{ $course->instructor->name }}
                                            </p>
                                            @php
                                                $pendingAssignments = $course->assignments->filter(function($a) {
                                                    return $a->submissions->isEmpty();
                                                })->count();
                                            @endphp
                                            <div class="d-flex justify-content-between align-items-center mt-3">
                                                @if($pendingAssignments > 0)
                                                    <span class="badge bg-warning text-dark">{{ $pendingAssignments }} pending</span>
                                                @else
                                                    <span class="badge bg-success">Up to date</span>
                                                @endif
                                            </div>
                                            <div class="mt-3">
                                                <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-primary w-100">
                                                    View Course
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('courses.index') }}" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-search fs-4 d-block mb-2"></i>
                                Browse Courses
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('schedule.student') }}" class="btn btn-outline-info w-100 py-3">
                                <i class="bi bi-calendar-week fs-4 d-block mb-2"></i>
                                View Schedule
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-success w-100 py-3">
                                <i class="bi bi-person-circle fs-4 d-block mb-2"></i>
                                Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
