<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createCourse(array $attributes = []): Course
{
    return Course::create(array_merge([
        'name' => 'Full Stack Development',
        'description' => 'Laravel and Vue full stack course',
        'duration' => 24,
        'fee' => 45000,
        'difficulty' => 'Medium',
        'is_active' => true,
    ], $attributes));
}

test('courses can be listed', function () {
    createCourse();

    $this->getJson('/api/courses')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Full Stack Development')
        ->assertJsonPath('data.0.is_active', true);
});

test('a course can be created', function () {
    $this->postJson('/api/courses', [
        'name' => 'Full Stack Development',
        'description' => 'Laravel and Vue full stack course',
        'duration' => 24,
        'fee' => 45000,
        'difficulty' => 'Medium',
        'is_active' => true,
    ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Full Stack Development');

    $this->assertDatabaseHas('courses', ['name' => 'Full Stack Development']);
});

test('course creation validates the request', function () {
    $this->postJson('/api/courses', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);
});

test('course difficulty must be valid', function () {
    $this->postJson('/api/courses', [
        'name' => 'Full Stack Development',
        'duration' => 24,
        'fee' => 45000,
        'difficulty' => 'Expert',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('difficulty');
});

test('a course can be shown', function () {
    $course = createCourse();

    $this->getJson("/api/courses/{$course->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $course->id);
});

test('a course can be updated', function () {
    $course = createCourse();

    $this->putJson("/api/courses/{$course->id}", [
        'name' => 'Full Stack Development',
        'description' => 'Laravel, Vue and REST APIs',
        'duration' => 30,
        'fee' => 50000,
        'difficulty' => 'Hard',
        'is_active' => false,
    ])
        ->assertOk()
        ->assertJsonPath('data.duration', 30)
        ->assertJsonPath('data.difficulty', 'Hard')
        ->assertJsonPath('data.is_active', false);
});

test('a course can be deleted', function () {
    $course = createCourse();

    $this->deleteJson("/api/courses/{$course->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('an unknown course returns not found', function () {
    $this->getJson('/api/courses/99999')
        ->assertNotFound();
});
