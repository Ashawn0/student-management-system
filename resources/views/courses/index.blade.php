<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold text-dark mb-0">{{ __('Courses') }}</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <section class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <h3 class="h5 text-dark">{{ __('Join a course') }}</h3>
                            <p class="text-muted small mb-0">{{ __('Enter the enrollment code shared by your instructor.') }}</p>
                        </div>
                        <div class="col-md-6">
                            <form method="POST" action="{{ route('courses.join') }}" class="d-flex gap-2">
                                @csrf
                                <input type="text" name="enrollment_code" placeholder="ABC12345" class="form-control" required>
                                <x-primary-button>{{ __('Join') }}</x-primary-button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mb-5">
                <h3 class="h5 text-dark mb-3">{{ __('Enrolled courses') }}</h3>
                <div class="row g-4">
                    @foreach ($enrolledCourses as $course)
                        <div class="col-md-6 col-lg-4">
                            <article class="card h-100 shadow-sm border-0 hover-shadow transition">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h4 class="h6 card-title mb-1">{{ $course->title }}</h4>
                                            <p class="text-muted small mb-0">{{ $course->instructor->name ?? __('Instructor TBD') }}</p>
                                        </div>
                                        <span class="badge bg-light text-dark border">{{ $course->term }}</span>
                                    </div>
                                    <p class="card-text text-muted small line-clamp-3">{{ $course->description ?? __('No description yet.') }}</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <small class="text-muted">{{ trans_choice(':count assignment|:count assignments', $course->assignments_count, ['count' => $course->assignments_count]) }}</small>
                                        <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-primary">{{ __('Open') }}</a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $enrolledCourses->links() }}
                </div>
            </section>

            @if ($teachingCourses)
                <section>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h5 text-dark mb-0">{{ __('Teaching') }}</h3>
                        <a href="{{ route('courses.create') }}" class="btn btn-sm btn-primary">{{ __('New course') }}</a>
                    </div>
                    <div class="row g-4">
                        @foreach ($teachingCourses as $course)
                            <div class="col-md-6">
                                <article class="card h-100 border-dashed border-primary bg-light">
                                    <div class="card-body">
                                        <h4 class="h6 card-title">{{ $course->title }}</h4>
                                        <p class="text-muted small mb-1">{{ trans_choice(':count learner|:count learners', $course->students_count, ['count' => $course->students_count]) }}</p>
                                        <p class="text-muted small mb-2">{{ __('Code: :code', ['code' => $course->enrollment_code]) }}</p>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-link p-0 text-decoration-none">{{ __('Edit') }}</a>
                                            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-link p-0 text-decoration-none">{{ __('Manage') }}</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        {{ $teachingCourses->links() }}
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
