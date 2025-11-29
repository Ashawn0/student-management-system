<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold text-dark mb-0">{{ __('Edit course') }}</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <form method="POST" action="{{ route('courses.update', $course) }}">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <x-input-label for="title" value="{{ __('Title') }}" />
                                    <x-text-input id="title" name="title" type="text" class="mt-1" value="{{ old('title', $course->title) }}" required />
                                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                                </div>

                                <div class="mb-3">
                                    <x-input-label for="description" value="{{ __('Description') }}" />
                                    <textarea id="description" name="description" rows="4" class="form-control mt-1">{{ old('description', $course->description) }}</textarea>
                                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-4">
                                        <x-input-label for="term" value="{{ __('Term') }}" />
                                        <x-text-input id="term" name="term" type="text" class="mt-1" value="{{ old('term', $course->term) }}" />
                                    </div>
                                    <div class="col-md-4">
                                        <x-input-label for="credits" value="{{ __('Credits') }}" />
                                        <x-text-input id="credits" name="credits" type="number" class="mt-1" value="{{ old('credits', $course->credits) }}" />
                                    </div>
                                    <div class="col-md-4">
                                        <x-input-label for="status" value="{{ __('Status') }}" />
                                        <select id="status" name="status" class="form-select mt-1">
                                            @foreach (['draft', 'published', 'archived'] as $status)
                                                <option value="{{ $status }}" @selected(old('status', $course->status) === $status)>{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <x-input-label for="starts_at" value="{{ __('Starts at') }}" />
                                        <x-text-input id="starts_at" name="starts_at" type="date" class="mt-1" value="{{ optional($course->starts_at)->toDateString() }}" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-input-label for="ends_at" value="{{ __('Ends at') }}" />
                                        <x-text-input id="ends_at" name="ends_at" type="date" class="mt-1" value="{{ optional($course->ends_at)->toDateString() }}" />
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <x-input-label for="visibility" value="{{ __('Visibility') }}" />
                                    <select id="visibility" name="visibility" class="form-select mt-1">
                                        @foreach (['private', 'institution', 'public'] as $visibility)
                                            <option value="{{ $visibility }}" @selected(old('visibility', $course->visibility) === $visibility)>{{ ucfirst($visibility) }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('courses.show', $course) }}" class="btn btn-link text-decoration-none text-muted">{{ __('Cancel') }}</a>
                                    <x-primary-button>{{ __('Save changes') }}</x-primary-button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
