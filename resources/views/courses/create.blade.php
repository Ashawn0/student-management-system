<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold text-dark mb-0">{{ __('Create course') }}</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <form method="POST" action="{{ route('courses.store') }}">
                                @csrf
                                <div class="mb-3">
                                    <x-input-label for="code" value="{{ __('Course code') }}" />
                                    <x-text-input id="code" name="code" type="text" class="mt-1" required />
                                    <x-input-error :messages="$errors->get('code')" class="mt-2" />
                                </div>

                                <div class="mb-3">
                                    <x-input-label for="title" value="{{ __('Title') }}" />
                                    <x-text-input id="title" name="title" type="text" class="mt-1" required />
                                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                                </div>

                                <div class="mb-3">
                                    <x-input-label for="description" value="{{ __('Description') }}" />
                                    <textarea id="description" name="description" rows="4" class="form-control mt-1"></textarea>
                                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <x-input-label for="term" value="{{ __('Term / semester') }}" />
                                        <x-text-input id="term" name="term" type="text" class="mt-1" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-input-label for="credits" value="{{ __('Credits') }}" />
                                        <x-text-input id="credits" name="credits" type="number" min="0" max="10" class="mt-1" />
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <x-input-label for="starts_at" value="{{ __('Starts at') }}" />
                                        <x-text-input id="starts_at" name="starts_at" type="date" class="mt-1" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-input-label for="ends_at" value="{{ __('Ends at') }}" />
                                        <x-text-input id="ends_at" name="ends_at" type="date" class="mt-1" />
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <x-input-label for="visibility" value="{{ __('Visibility') }}" />
                                    <select id="visibility" name="visibility" class="form-select mt-1">
                                        <option value="private">{{ __('Private (invite only)') }}</option>
                                        <option value="institution">{{ __('Institution (code required)') }}</option>
                                        <option value="public">{{ __('Public (anyone can view)') }}</option>
                                    </select>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('courses.index') }}" class="btn btn-link text-decoration-none text-muted">
                                        {{ __('Cancel') }}
                                    </a>
                                    <x-primary-button>{{ __('Create course') }}</x-primary-button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
