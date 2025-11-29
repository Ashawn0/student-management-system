<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 fw-bold text-dark mb-0">
                {{ __('Professor Dashboard') }}
            </h2>
            <a href="{{ route('courses.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Create New Course
            </a>
        </div>
    </x-slot>

    <div class="row g-4">
        {{-- Overview Metrics --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small fw-bold mb-3">My Courses</h6>
                    <h3 class="fw-bold text-primary mb-0">{{ $courses->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small fw-bold mb-3">Total Students</h6>
                    <h3 class="fw-bold text-success mb-0">{{ $totalStudents }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small fw-bold mb-3">Assignments</h6>
                    <h3 class="fw-bold text-info mb-0">{{ $totalAssignments }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small fw-bold mb-3">Pending Grading</h6>
                    <h3 class="fw-bold text-warning mb-0">{{ $pendingSubmissions }}</h3>
                </div>
            </div>
        </div>

        {{-- My Courses --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">My Courses</h5>
                    <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    @if($courses->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">You haven't created any courses yet.</p>
                            <a href="{{ route('courses.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Create Your First Course
                            </a>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($courses->take(6) as $course)
                                <div class="col-md-4">
                                    <div class="card h-100 border">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold">
                                                <a href="{{ route('courses.show', $course) }}" class="text-decoration-none text-dark">
                                                    {{ $course->title }}
                                                </a>
                                            </h6>
                                            <p class="text-muted small mb-2">{{ $course->code }}</p>
                                            <div class="d-flex justify-content-between align-items-center mt-3">
                                                <span class="badge bg-primary">{{ $course->students_count }} students</span>
                                                <span class="badge bg-secondary">{{ $course->assignments_count }} assignments</span>
                                            </div>
                                            <div class="mt-3">
                                                <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-primary w-100">
                                                    Manage Course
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
        </div>

        {{-- Quick Actions --}}
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('courses.create') }}" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-plus-circle fs-4 d-block mb-2"></i>
                                Create Course
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary w-100 py-3">
                                <i class="bi bi-book fs-4 d-block mb-2"></i>
                                View All Courses
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('schedule.professor') }}" class="btn btn-outline-info w-100 py-3">
                                <i class="bi bi-calendar-week fs-4 d-block mb-2"></i>
                                View Schedule
                            </a>
                        </div>
                        <div class="col-md-3">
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
