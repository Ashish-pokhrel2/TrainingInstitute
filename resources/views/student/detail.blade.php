@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="card">
    <h1>Student Details</h1>

    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <p><strong>Address:</strong> {{ $student->address }}</p>
    <p>
        <strong>Date of Birth:</strong>
        {{ $student->date_of_birth?->format('d M Y') }}
    </p>
    <p>
        <strong>Age:</strong>
        {{ $student->age ?? 'Not available' }}
    </p>

    <div class="mt-4">
    <a class="btn" href="{{ route('students.edit', $student) }}">Edit Student</a>
    </div>
    <a class="btn-link" href="{{ route('students.index') }}">Back to Students</a>
</div>
@endsection