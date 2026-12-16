<nav class="bg-white shadow-sm">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3">
        <span class="text-lg font-bold text-indigo-600">Training Institute</span>
        <div class="flex items-center gap-4 text-sm">
            @auth
                <a href="{{ route('courses.index') }}">Courses</a>
                <a href="{{ route('students.index') }}">Students</a>
                <span class="text-gray-500">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Log Out</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">Login</a>
            @endguest
        </div>
    </div>
</nav>
