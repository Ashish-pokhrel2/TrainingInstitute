<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('course.list', [
            'courses' => $user->role === 'admin'
                ? Course::latest()->get()
                : $user->courses()->latest()->get(),
        ]);
    }

    public function search(Request $request)
    {
        $user = $request->user();
        $term = trim((string) $request->query('search', ''));

        // Admins search every course, normal users only their own.
        $query = $user->role === 'admin' ? Course::query() : $user->courses();

        if ($term !== '') {
            $escaped = addcslashes($term, '\\%_');
            $query->where('name', 'like', "%{$escaped}%");
        }

        return response()->json($query->latest()->get());
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $course = $request->user()->courses()->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}
