@php use Illuminate\Support\Facades\Storage; @endphp
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h2 class="h4 font-weight-bold text-dark mb-1">{{ $course->title }}</h2>
                <p class="text-muted small mb-0">{{ $course->code }} · {{ $course->term ?? __('No term set') }}</p>
            </div>
            <div class="d-flex align-items-center gap-3 text-muted small">
                <span>{{ __('Enrollment code: :code', ['code' => $course->enrollment_code]) }}</span>
                <span class="badge bg-success-subtle text-success border border-success-subtle">{{ ucfirst($course->status) }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success mb-4" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <div class="row g-4">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Overview -->
                    <section class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <h3 class="h5 text-dark mb-3">{{ __('Course overview') }}</h3>
                            <p class="text-muted small">{{ $course->description ?? __('No description provided yet.') }}</p>
                            <div class="row g-3 mt-2">
                                <div class="col-sm-6">
                                    <small class="text-uppercase text-muted fw-bold">{{ __('Instructor') }}</small>
                                    <p class="mb-0 small">{{ $course->instructor->name }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-uppercase text-muted fw-bold">{{ __('Schedule') }}</small>
                                    <p class="mb-0 small">
                                        {{ optional($course->starts_at)->format('M d, Y') ?? 'TBD' }} – {{ optional($course->ends_at)->format('M d, Y') ?? 'TBD' }}
                                    </p>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-uppercase text-muted fw-bold">{{ __('Credits') }}</small>
                                    <p class="mb-0 small">{{ $course->credits ?? '—' }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-uppercase text-muted fw-bold">{{ __('Visibility') }}</small>
                                    <p class="mb-0 small">{{ ucfirst($course->visibility) }}</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Modules & Lessons -->
                    <section class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <h3 class="h5 text-dark mb-4">{{ __('Modules & lessons') }}</h3>
                            <div class="d-flex flex-column gap-3">
                                @forelse ($course->modules as $module)
                                    <article class="card border-light bg-light">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div>
                                                    <h4 class="h6 mb-1">{{ $module->title }}</h4>
                                                    <p class="text-muted small mb-0">{{ $module->description }}</p>
                                                </div>
                                                <small class="text-muted">{{ __('Position :pos', ['pos' => $module->position]) }}</small>
                                            </div>
                                            
                                            <ul class="list-group list-group-flush rounded border-0">
                                                @forelse ($module->lessons as $lesson)
                                                    <li class="list-group-item bg-white border-light">
                                                        <p class="mb-1 fw-medium small">{{ $lesson->title }}</p>
                                                        <p class="mb-0 text-muted small">{{ $lesson->summary }}</p>
                                                    </li>
                                                @empty
                                                    <li class="list-group-item bg-transparent text-muted small fst-italic">{{ __('No lessons yet.') }}</li>
                                                @endforelse
                                            </ul>

                                            @if ($isInstructor)
                                                <form action="{{ route('modules.lessons.store', $module) }}" method="POST" class="mt-3 p-3 border border-dashed rounded bg-white">
                                                    @csrf
                                                    <div class="mb-2">
                                                        <x-text-input name="title" placeholder="{{ __('Lesson title') }}" class="form-control-sm" required />
                                                    </div>
                                                    <div class="mb-2">
                                                        <textarea name="summary" rows="2" placeholder="{{ __('Short summary') }}" class="form-control form-control-sm"></textarea>
                                                    </div>
                                                    <x-primary-button class="btn-sm">{{ __('Add lesson') }}</x-primary-button>
                                                </form>
                                            @endif
                                        </div>
                                    </article>
                                @empty
                                    <p class="text-muted small text-center py-3">{{ __('No modules yet.') }}</p>
                                @endforelse
                            </div>
                        </div>
                    </section>

                    <!-- Assignments -->
                    <section class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h3 class="h5 text-dark mb-0">{{ __('Assignments') }}</h3>
                            </div>

                            @if ($isInstructor)
                                <form action="{{ route('courses.assignments.store', $course) }}" method="POST" class="mb-4 p-3 border border-dashed rounded bg-light">
                                    @csrf
                                    <div class="mb-3">
                                        <x-text-input name="title" placeholder="{{ __('Assignment title') }}" required />
                                    </div>
                                    <div class="mb-3">
                                        <textarea name="instructions" rows="3" placeholder="{{ __('Instructions') }}" class="form-control"></textarea>
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <x-input-label value="{{ __('Due date') }}" />
                                            <x-text-input type="datetime-local" name="due_at" class="mt-1" />
                                        </div>
                                        <div class="col-md-6">
                                            <x-input-label value="{{ __('Max score') }}" />
                                            <x-text-input type="number" name="max_score" value="100" class="mt-1" />
                                        </div>
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <x-input-label value="{{ __('Submission type') }}" />
                                            <select name="submission_type" class="form-select mt-1">
                                                <option value="both">{{ __('Text & file') }}</option>
                                                <option value="text">{{ __('Text only') }}</option>
                                                <option value="upload">{{ __('File upload') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 d-flex align-items-end">
                                            <div class="form-check mb-2">
                                                <input id="is_group_work" type="checkbox" name="is_group_work" value="1" class="form-check-input">
                                                <label for="is_group_work" class="form-check-label small">{{ __('Group work') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                    <x-primary-button>{{ __('Publish assignment') }}</x-primary-button>
                                </form>
                            @endif

                            <div class="d-flex flex-column gap-3">
                                @forelse ($course->assignments as $assignment)
                                    @php($submission = $assignment->submissions->first())
                                    <article class="card border-light">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <div>
                                                    <h4 class="h6 mb-1">{{ $assignment->title }}</h4>
                                                    <p class="text-muted small mb-0">{{ __('Due :date', ['date' => optional($assignment->due_at)->format('M d, H:i') ?? __('Flexible')]) }}</p>
                                                </div>
                                                <span class="badge bg-light text-dark border">{{ __('Max :score pts', ['score' => $assignment->max_score]) }}</span>
                                            </div>
                                            <p class="text-muted small mb-3 line-clamp-3">{{ $assignment->instructions }}</p>

                                            @if (!$isInstructor)
                                                <form action="{{ route('assignments.submissions.store', $assignment) }}" method="POST" enctype="multipart/form-data" class="p-3 border border-dashed rounded bg-light">
                                                    @csrf
                                                    @if (in_array($assignment->submission_type, ['text', 'both']))
                                                        <div class="mb-2">
                                                            <textarea name="content" rows="2" placeholder="{{ __('Write your response') }}" class="form-control form-control-sm">{{ $submission->content ?? '' }}</textarea>
                                                        </div>
                                                    @endif
                                                    @if (in_array($assignment->submission_type, ['upload', 'both']))
                                                        <div class="mb-2">
                                                            <input type="file" name="attachment" class="form-control form-control-sm" />
                                                        </div>
                                                    @endif
                                                    <x-primary-button class="btn-sm">{{ $submission ? __('Update submission') : __('Submit') }}</x-primary-button>
                                                </form>
                                            @else
                                                <p class="text-muted small mb-0">{{ trans_choice(':count submission|:count submissions', $assignment->submissions->count(), ['count' => $assignment->submissions->count()]) }}</p>
                                            @endif
                                        </div>
                                    </article>
                                @empty
                                    <p class="text-muted small text-center">{{ __('No assignments yet.') }}</p>
                                @endforelse
                            </div>
                        </div>
                    </section>

                    <!-- Discussion Board -->
                    <section class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <h3 class="h5 text-dark mb-4">{{ __('Discussion board') }}</h3>
                            
                            <div class="d-flex flex-column gap-3 mb-4">
                                @forelse ($course->discussionThreads as $thread)
                                    <article class="card border-light">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <div>
                                                    <h4 class="h6 mb-1">{{ $thread->title }}</h4>
                                                    <p class="text-muted small mb-0">{{ $thread->author->name }} · {{ $thread->last_activity_at?->diffForHumans() }}</p>
                                                </div>
                                                <small class="text-muted">{{ trans_choice(':count reply|:count replies', $thread->posts->count(), ['count' => $thread->posts->count()]) }}</small>
                                            </div>
                                            <p class="text-muted small mb-3">{{ $thread->body }}</p>

                                            <div class="border-top pt-3 mb-3">
                                                @foreach ($thread->posts->take(3) as $post)
                                                    <p class="small text-muted mb-1">
                                                        <span class="fw-bold text-dark">{{ $post->author->name }}:</span> {{ $post->body }}
                                                    </p>
                                                @endforeach
                                            </div>

                                            <form action="{{ route('threads.posts.store', $thread) }}" method="POST" class="d-flex gap-2">
                                                @csrf
                                                <input type="text" name="body" placeholder="{{ __('Add a reply') }}" class="form-control form-control-sm" required>
                                                <x-primary-button class="btn-sm">{{ __('Reply') }}</x-primary-button>
                                            </form>
                                        </div>
                                    </article>
                                @empty
                                    <p class="text-muted small text-center">{{ __('No discussions yet.') }}</p>
                                @endforelse
                            </div>

                            <form action="{{ route('courses.threads.store', $course) }}" method="POST" class="p-3 border border-dashed rounded bg-light">
                                @csrf
                                <div class="mb-2">
                                    <x-text-input name="title" placeholder="{{ __('Start a new topic') }}" required />
                                </div>
                                <div class="mb-2">
                                    <textarea name="body" rows="3" placeholder="{{ __('Share an idea, question, or challenge...') }}" class="form-control" required></textarea>
                                </div>
                                <x-primary-button>{{ __('Post thread') }}</x-primary-button>
                            </form>
                        </div>
                    </section>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    @if ($isInstructor)
                        <!-- Instructor Actions -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-body">
                                <h3 class="h6 text-dark mb-3">{{ __('Invite participant') }}</h3>
                                <form action="{{ route('courses.enroll', $course) }}" method="POST">
                                    @csrf
                                    <div class="mb-2">
                                        <x-input-label for="email" value="{{ __('Email') }}" />
                                        <x-text-input id="email" name="email" type="email" class="mt-1" required />
                                    </div>
                                    <div class="mb-3">
                                        <x-input-label for="role" value="{{ __('Role') }}" />
                                        <select id="role" name="role" class="form-select mt-1">
                                            <option value="student">{{ __('Student') }}</option>
                                            <option value="ta">{{ __('Teaching assistant') }}</option>
                                        </select>
                                    </div>
                                    <x-primary-button class="w-100">{{ __('Send invite') }}</x-primary-button>
                                </form>
                            </div>
                        </div>

                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-body">
                                <h3 class="h6 text-dark mb-3">{{ __('Add module') }}</h3>
                                <form action="{{ route('courses.modules.store', $course) }}" method="POST">
                                    @csrf
                                    <div class="mb-2">
                                        <x-text-input name="title" placeholder="{{ __('Module title') }}" required />
                                    </div>
                                    <div class="mb-3">
                                        <textarea name="description" rows="3" placeholder="{{ __('Summary or objectives') }}" class="form-control"></textarea>
                                    </div>
                                    <x-primary-button class="w-100">{{ __('Create module') }}</x-primary-button>
                                </form>
                            </div>
                        </div>
                    @endif

                    <!-- Resources -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <h3 class="h6 text-dark mb-3">{{ __('Resources') }}</h3>
                            <ul class="list-group list-group-flush mb-3">
                                @forelse ($course->resources as $resource)
                                    <li class="list-group-item px-0 border-light">
                                        <p class="mb-0 fw-medium small">{{ $resource->title }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">{{ ucfirst($resource->type) }}</small>
                                            @if ($resource->external_url)
                                                <a href="{{ $resource->external_url }}" target="_blank" class="btn btn-link btn-sm p-0 text-decoration-none">{{ __('Open link') }}</a>
                                            @elseif ($resource->file_path)
                                                <a href="{{ Storage::url($resource->file_path) }}" target="_blank" class="btn btn-link btn-sm p-0 text-decoration-none">{{ __('Download') }}</a>
                                            @endif
                                        </div>
                                    </li>
                                @empty
                                    <li class="list-group-item px-0 text-muted small fst-italic">{{ __('No resources uploaded.') }}</li>
                                @endforelse
                            </ul>

                            @if ($isInstructor)
                                <form action="{{ route('courses.resources.store', $course) }}" method="POST" enctype="multipart/form-data" class="p-3 border border-dashed rounded bg-light">
                                    @csrf
                                    <div class="mb-2">
                                        <x-text-input name="title" placeholder="{{ __('Resource title') }}" class="form-control-sm" required />
                                    </div>
                                    <div class="mb-2">
                                        <textarea name="description" rows="2" placeholder="{{ __('Optional description') }}" class="form-control form-control-sm"></textarea>
                                    </div>
                                    <div class="mb-2">
                                        <select name="type" class="form-select form-select-sm">
                                            <option value="link">{{ __('Link') }}</option>
                                            <option value="file">{{ __('File') }}</option>
                                            <option value="video">{{ __('Video') }}</option>
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <x-text-input name="external_url" placeholder="https://" class="form-control-sm" />
                                    </div>
                                    <div class="mb-2">
                                        <input type="file" name="file" class="form-control form-control-sm" />
                                    </div>
                                    <x-primary-button class="btn-sm w-100">{{ __('Add resource') }}</x-primary-button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <!-- Announcements -->
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h3 class="h6 text-dark mb-3">{{ __('Announcements') }}</h3>
                            <div class="d-flex flex-column gap-3 mb-3">
                                @forelse ($course->announcements as $announcement)
                                    <article class="border-bottom pb-3 last:border-0 last:pb-0">
                                        <p class="mb-1 fw-medium small">{{ $announcement->title }}</p>
                                        <p class="text-muted small mb-1" style="font-size: 0.75rem;">{{ $announcement->author->name }} · {{ $announcement->published_at?->diffForHumans() }}</p>
                                        <p class="text-muted small mb-0">{{ $announcement->body }}</p>
                                    </article>
                                @empty
                                    <p class="text-muted small fst-italic">{{ __('No announcements yet.') }}</p>
                                @endforelse
                            </div>

                            @if ($isInstructor)
                                <form action="{{ route('courses.announcements.store', $course) }}" method="POST" class="p-3 border border-dashed rounded bg-light">
                                    @csrf
                                    <div class="mb-2">
                                        <x-text-input name="title" placeholder="{{ __('Announcement title') }}" class="form-control-sm" required />
                                    </div>
                                    <div class="mb-2">
                                        <textarea name="body" rows="3" placeholder="{{ __('Share an update...') }}" class="form-control form-control-sm" required></textarea>
                                    </div>
                                    <x-primary-button class="btn-sm w-100">{{ __('Publish') }}</x-primary-button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
