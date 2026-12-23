@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1>Students</h1>
                <p class="mt-1 text-sm text-gray-600">View, search, and manage student records.</p>
            </div>
            <a class="btn" href="{{ route('students.create') }}">Add Student</a>
        </div>

        <div class="card">
            <div class="max-w-md">
                <label for="student-search">Search Students</label>
                <input type="search" id="student-search" placeholder="Search students...">
            </div>

            <div id="student-error" class="alert-error mt-4 hidden"></div>

            <div class="mt-6 overflow-x-auto">
                <table class="min-w-[680px] w-full border-collapse text-left text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">ID</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Name</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Email</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Phone</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-table-body" class="divide-y divide-gray-100">
                        {{-- Students will be loaded using Fetch API --}}
                    </tbody>
                </table>
            </div>

            <div id="student-pagination" class="mt-4 flex flex-col gap-3 border-t border-gray-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <span id="student-page" class="text-sm text-gray-600">Page 1</span>
                <div class="flex gap-2">
                    <button type="button" id="student-previous" class="btn-secondary" disabled>Previous</button>
                    <button type="button" id="student-next" class="btn-secondary">Next</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentTimeout;

    const studentSearch = document.querySelector('#student-search');
    const studentBody = document.querySelector('#student-table-body');
    const studentError = document.querySelector('#student-error');

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    async function loadStudents(page = 1) {
        const params = new URLSearchParams({ search: studentSearch.value, page });

        if (studentController) studentController.abort();
        studentController = new AbortController();

        try {
            const response = await fetch(`{{ route('students.data') }}?${params}`, {
                headers: { 'Accept': 'application/json' },
                signal: studentController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server responded with status ${response.status}`);
            }

            const data = await response.json();

            studentError.classList.add('hidden');
            studentBody.innerHTML = renderStudents(data);
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') return;
            studentError.textContent = 'Could not load students. Please try again.';
            studentError.classList.remove('hidden');
        }
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return '<tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No students found.</td></tr>';
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        return data.students.map(student => `
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-700">${student.id}</td>
                <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                <td class="px-4 py-3 text-gray-700">${escapeHtml(student.email)}</td>
                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                <td class="px-4 py-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="/students/${student.id}" class="btn-secondary !w-auto !px-3 !py-1.5">View</a>
                        <a href="/students/${student.id}/edit" class="btn-secondary !w-auto !px-3 !py-1.5">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="m-0 inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn-danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        document.querySelector('#student-previous').disabled = currentStudentPage === 1;
        document.querySelector('#student-next').disabled = currentStudentPage === lastStudentPage;
        document.querySelector('#student-page').textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
    });

    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
    });

    studentSearch.addEventListener('input', function () {
        clearTimeout(studentTimeout);
        studentTimeout = setTimeout(() => loadStudents(1), 300);
    });
</script>
@endpush
