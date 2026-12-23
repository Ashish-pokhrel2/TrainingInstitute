@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1>Courses</h1>
                <p class="mt-1 text-sm text-gray-600">Manage course offerings, fees, and availability.</p>
            </div>
            <a class="btn" href="{{ route('courses.create') }}">Add Course</a>
        </div>

        <div class="card">
            <div class="max-w-md">
                <label for="course-search">Search Courses</label>
                <input type="search" id="course-search" placeholder="Search by course name...">
            </div>

            <div id="course-error" class="alert-error mt-4 hidden"></div>

            <div class="mt-6 overflow-x-auto">
                <table class="min-w-[760px] w-full border-collapse text-left text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">ID</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Name</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Duration (weeks)</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Fee</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Difficulty</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Active</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="course-results" class="divide-y divide-gray-100">
                        @forelse($courses as $course)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-700">{{ $course->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $course->duration }}</td>
                                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('courses.show', $course) }}" class="btn-secondary !w-auto !px-3 !py-1.5">View</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="btn-secondary !w-auto !px-3 !py-1.5">Edit</a>
                                        <form
                                            action="{{ route('courses.destroy', $course) }}"
                                            method="POST"
                                            class="m-0 inline"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    const courseError = document.querySelector('#course-error');
    let searchTimeout;
    let courseController = null;

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    async function searchCourses(search) {
        if (courseController) courseController.abort();
        courseController = new AbortController();

        const params = new URLSearchParams({ search });

        try {
            const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                headers: { 'Accept': 'application/json' },
                signal: courseController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server responded with status ${response.status}`);
            }

            const courses = await response.json();
            courseError.classList.add('hidden');
            courseResults.innerHTML = courses.length
                ? courses.map(buildTableRow).join('')
                : '<tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No courses found.</td></tr>';
        } catch (error) {
            if (error.name === 'AbortError') return;
            courseError.textContent = 'Could not load courses. Please try again.';
            courseError.classList.remove('hidden');
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => searchCourses(this.value), 300);
    });

    function buildTableRow(course) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        return `
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-700">${course.id}</td>
                <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${course.duration}</td>
                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${Number(course.fee).toFixed(2)}</td>
                <td class="px-4 py-3 text-gray-700">${escapeHtml(course.difficulty)}</td>
                <td class="px-4 py-3 text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                <td class="px-4 py-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="/courses/${course.id}" class="btn-secondary !w-auto !px-3 !py-1.5">View</a>
                        <a href="/courses/${course.id}/edit" class="btn-secondary !w-auto !px-3 !py-1.5">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="m-0 inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn-danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        `;
    }
</script>
@endpush
