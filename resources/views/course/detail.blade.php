@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="card">
    <h1>Course Details</h1>

    <p><strong>ID:</strong> {{ $course->id }}</p>
    <p><strong>Name:</strong> {{ $course->name }}</p>
    <p><strong>Description:</strong> {{ $course->description }}</p>
    <p><strong>Duration (weeks):</strong> {{ $course->duration }}</p>
    <p><strong>Fee:</strong> {{ number_format($course->fee, 2) }}</p>
    <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
    <p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

    <div class="mt-4">
    <a class="btn" href="{{ route('courses.edit', $course) }}">Edit Course</a>
    </div>
    <a class="btn-link" href="{{ route('courses.index') }}">Back to Courses</a>
</div>
@endsection