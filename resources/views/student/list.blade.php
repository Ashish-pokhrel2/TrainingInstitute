@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <a class="btn" href="{{ route('students.create') }}">Create Student</a>

    <div class="form-group mt-4">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students...">
    </div>

    <div id="student-error" class="alert-error hidden"></div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination" class="mt-4 flex items-center gap-4">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next">Next</button>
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
            return '<tr><td colspan="5">No students found.</td></tr>';
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        return data.students.map(student => `
            <tr>
                <td>${student.id}</td>
                <td>${escapeHtml(student.name)}</td>
                <td>${escapeHtml(student.email)}</td>
                <td>${escapeHtml(student.phone)}</td>
                <td class="flex items-center gap-3">
                    <a href="/students/${student.id}">View</a>
                    <a href="/students/${student.id}/edit">Edit</a>
                    <form action="/students/${student.id}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        `).join('');
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        document.querySelector('#student-previous').disabled = currentStudentPage === 1;
        document.querySelector('#student-next').disabled = currentStudentPage === lastStudentPage;
        document.querySelector('#student-page').textContent = `Page ${currentStudentPage}`;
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
