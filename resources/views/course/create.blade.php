@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="mx-auto w-full max-w-2xl space-y-6">
        <div>
            <h1>Create Course</h1>
            <p class="mt-1 text-sm text-gray-600">Add a new course to the training institute.</p>
        </div>

        @include('partials.errors')

        <div class="card">
            <form action="{{ route('courses.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}">
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description') }}</textarea>
                    @error('description') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="duration">Duration (weeks)</label>
                        <input type="number" id="duration" name="duration" value="{{ old('duration') }}" min="1">
                        @error('duration') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="fee">Fee</label>
                        <input type="number" id="fee" name="fee" step="0.01" value="{{ old('fee') }}" min="0">
                        @error('fee') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="difficulty">Difficulty</label>
                    <select id="difficulty" name="difficulty">
                        @foreach(['Easy', 'Medium', 'Hard'] as $level)
                            <option
                                value="{{ $level }}"
                                {{ old('difficulty', '') === $level ? 'selected' : '' }}
                            >
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>
                    @error('difficulty') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        {{ old('is_active', true) ? 'checked' : '' }}
                    >
                    <label for="is_active" class="mb-0">Active</label>
                </div>
                @error('is_active') <p class="field-error">{{ $message }}</p> @enderror

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('courses.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn">Create Course</button>
                </div>
            </form>
        </div>
    </div>
@endsection
