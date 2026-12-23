@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <div class="mx-auto w-full max-w-2xl space-y-6">
        <div>
            <h1>Create Student</h1>
            <p class="mt-1 text-sm text-gray-600">Add a new student record.</p>
        </div>

        @include('partials.errors')

        <div class="card">
            <form action="{{ route('students.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}">
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}">
                        @error('email') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone">Phone</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
                        @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="address">Address</label>
                    <textarea id="address" name="address">{{ old('address') }}</textarea>
                    @error('address') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="date_of_birth">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
                    @error('date_of_birth') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('students.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn">Create Student</button>
                </div>
            </form>
        </div>
    </div>
@endsection
