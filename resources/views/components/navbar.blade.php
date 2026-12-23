<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ auth()->check() ? route('courses.index') : route('login') }}" class="text-lg font-bold tracking-tight text-white hover:text-gray-200">
            Training Institute
        </a>

        <div class="flex flex-col gap-2 text-sm md:flex-row md:items-center md:gap-3">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 transition {{ request()->routeIs('courses.*') ? 'bg-indigo-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 transition {{ request()->routeIs('students.*') ? 'bg-indigo-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>
                <span class="px-1 py-2 text-gray-300 md:px-2">
                    {{ auth()->user()->name }} <span class="text-gray-400">({{ auth()->user()->role }})</span>
                </span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="w-full rounded-md bg-gray-700 px-3 py-2 text-sm font-medium text-white transition hover:bg-gray-600 md:w-auto">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 transition {{ request()->routeIs('register') ? 'bg-indigo-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 transition {{ request()->routeIs('login') ? 'bg-indigo-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>
