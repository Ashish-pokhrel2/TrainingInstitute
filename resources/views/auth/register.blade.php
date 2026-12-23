@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="flex min-h-[60vh] items-start justify-center py-4 sm:py-10">
        <div class="w-full max-w-md">
            <div class="card">
                <div class="mb-6 text-center">
                    <h1 class="text-2xl font-bold text-gray-900">Register</h1>
                    <p class="mt-1 text-sm text-gray-600">Create an account to get started.</p>
                </div>

                @include('partials.errors')

                <form action="{{ route('register') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name">
                        @error('name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email">
                        @error('email') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" autocomplete="new-password">
                        @error('password') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn w-full">Register</button>
                </form>

                <p class="mt-6 text-center text-sm text-gray-600">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700">Login</a>
                </p>
            </div>
        </div>
    </div>
@endsection
