<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h4 font-weight-bold text-dark mb-0">
                    {{ __('Learning Dashboard') }}
                </h2>
                <p class="text-muted small mt-1 mb-0">
                    {{ __('Track courses, assignments, announcements, and conversations in one place.') }}
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('courses.index') }}" class="btn btn-primary btn-sm">
                    {{ __('View Courses') }}
                </a>
                @if (auth()->user()->isInstructor())
                    <a href="{{ route('courses.create') }}" class="btn btn-outline-primary btn-sm">
                        {{ __('Create Course') }}
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="row g-4">
            <div class="col-md-6">
                <section class="card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <h3 class="h5 card-title mb-3">{{ __('Upcoming deadlines') }}</h3>
                        <ul class="list-group list-group-flush">
                            @forelse ($upcomingAssignments as $assignment)
                                <li class="list-group-item px-0 border-bottom-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="mb-0 fw-medium">{{ $assignment->title }}</p>
                                            <small class="text-muted">{{ $assignment->course->title }} · {{ optional($assignment->due_at)->timezone(auth()->user()->timezone ?? config('app.timezone'))->format('M d, H:i') ?? __('Flexible due date') }}</small>
                                        </div>
                                        <span class="badge bg-light text-primary border border-primary-subtle">{{ $assignment->submission_type }}</span>
                                    </div>
                                </li>
                            @empty
                                <p class="text-muted small mb-0">{{ __('No upcoming assignments. Take a breather!') }}</p>
                            @endforelse
                        </ul>
                    </div>
                </section>
            </div>

            <div class="col-md-6">
                <section class="card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <h3 class="h5 card-title mb-3">{{ __('Latest announcements') }}</h3>
                        <ul class="list-group list-group-flush">
                            @forelse ($latestAnnouncements as $announcement)
                                <li class="list-group-item px-0 border-bottom-0">
                                    <p class="mb-0 fw-medium">{{ $announcement->title }}</p>
                                    <small class="text-muted">{{ $announcement->course->title }} · {{ $announcement->published_at?->diffForHumans() }}</small>
                                </li>
                            @empty
                                <p class="text-muted small mb-0">{{ __('No announcements yet.') }}</p>
                            @endforelse
                        </ul>
                    </div>
                </section>
            </div>
        </div>

        <section class="card shadow-sm border-0 mt-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="h5 card-title mb-0">{{ __('Enrolled courses') }}</h3>
                </div>
                <div class="row g-4">
                    @forelse ($enrolledCourses as $course)
                        <div class="col-md-6 col-lg-4">
                            <article class="card h-100 border-light bg-light">
                                <div class="card-body">
                                    <h4 class="h6 card-title">{{ $course->title }}</h4>
                                    <p class="card-text small text-muted mb-1">{{ $course->instructor->name ?? __('Instructor TBD') }}</p>
                                    <p class="card-text small text-muted mb-2">{{ trans_choice(':count assignment|:count assignments', $course->assignments_count, ['count' => $course->assignments_count]) }}</p>
                                    <a href="{{ route('courses.show', $course) }}" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold">{{ __('Open course') }} &rarr;</a>
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-muted small mb-0">{{ __('Join a course using the code provided by your instructor.') }}</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        @if ($teachingCourses)
            <section class="card shadow-sm border-0 mt-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h5 card-title mb-0">{{ __('Courses you teach') }}</h3>
                        <a href="{{ route('courses.create') }}" class="btn btn-link btn-sm text-decoration-none fw-bold">{{ __('New course') }}</a>
                    </div>
                    <div class="row g-4">
                        @forelse ($teachingCourses as $course)
                            <div class="col-md-6">
                                <article class="card h-100 border-light bg-light">
                                    <div class="card-body">
                                        <h4 class="h6 card-title">{{ $course->title }}</h4>
                                        <p class="card-text small text-muted mb-1">{{ trans_choice(':count learner|:count learners', $course->students_count, ['count' => $course->students_count]) }}</p>
                                        <p class="card-text small text-muted mb-2">{{ __('Enrollment code: :code', ['code' => $course->enrollment_code]) }}</p>
                                        <a href="{{ route('courses.show', $course) }}" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold">{{ __('Manage') }} &rarr;</a>
                                    </div>
                                </article>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="text-muted small mb-0">{{ __('You are not teaching a course yet.') }}</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>
        @endif

        <section class="card shadow-sm border-0 mt-4">
            <div class="card-body">
                <h3 class="h5 card-title mb-3">{{ __('Active discussions') }}</h3>
                <div class="list-group list-group-flush">
                    @forelse ($activeThreads as $thread)
                        <article class="list-group-item px-0 border-bottom-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-0 fw-medium">{{ $thread->title }}</p>
                                    <small class="text-muted">{{ $thread->course->title }} · {{ $thread->author->name }}</small>
                                </div>
                                <small class="text-muted">{{ $thread->last_activity_at?->diffForHumans() }}</small>
                            </div>
                        </article>
                    @empty
                        <p class="text-muted small mb-0">{{ __('No open discussions. Start one from any course!') }}</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
