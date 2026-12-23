<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 flex flex-col">
    <x-navbar />

    <main class="flex-1 w-full mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
        <x-alert />
        @yield('content')
    </main>

    <x-footer />
    @stack('scripts')
</body>
</html>
