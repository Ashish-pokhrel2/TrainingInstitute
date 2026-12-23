@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="flex min-h-[60vh] items-start justify-center py-4 sm:py-10">
        <div class="w-full max-w-md">
            <div class="card">
                <div class="mb-6 text-center">
                    <h1 class="text-2xl font-bold text-gray-900">Login</h1>
                    <p class="mt-1 text-sm text-gray-600">Sign in to manage courses and students.</p>
                </div>

                @include('partials.errors')

                <form action="{{ route('login') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email">
                        @error('email') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" autocomplete="current-password">
                        @error('password') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="btn w-full">Login</button>
                </form>

                <p class="mt-6 text-center text-sm text-gray-600">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700">Register</a>
                </p>
            </div>
        </div>
    </div>
@endsection
