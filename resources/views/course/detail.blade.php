@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1>Course Details</h1>
                <p class="mt-1 text-sm text-gray-600">View the full information for this course.</p>
            </div>
            <a href="{{ route('courses.edit', $course) }}" class="btn">Edit Course</a>
        </div>

        <div class="card">
            <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">ID</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm leading-6 text-gray-900">{{ $course->description ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Duration (weeks)</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->duration }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Fee</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ number_format($course->fee, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                    <dd class="mt-1">
                        <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-800">{{ $course->difficulty }}</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Active</dt>
                    <dd class="mt-1">
                        @if($course->is_active)
                            <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-800">Yes</span>
                        @else
                            <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-800">No</span>
                        @endif
                    </dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row">
                <a class="btn-secondary" href="{{ route('courses.index') }}">Back to Courses</a>
                <a class="btn" href="{{ route('courses.edit', $course) }}">Edit Course</a>
            </div>
        </div>
    </div>
@endsection
