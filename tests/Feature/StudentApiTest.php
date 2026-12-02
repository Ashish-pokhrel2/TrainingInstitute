<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createStudent(array $attributes = []): Student
{
    return Student::create(array_merge([
        'name' => 'Alice Sharma',
        'email' => 'alice@example.com',
        'phone' => '9800000001',
        'address' => 'Kathmandu',
        'date_of_birth' => '2003-05-14',
    ], $attributes));
}

test('students can be listed', function () {
    createStudent();

    $this->getJson('/api/students')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.email', 'alice@example.com')
        ->assertJsonPath('data.0.date_of_birth', '2003-05-14');
});

test('a student can be created', function () {
    $this->postJson('/api/students', [
        'name' => 'Alice Sharma',
        'email' => 'alice@example.com',
        'phone' => '9800000001',
        'address' => 'Kathmandu',
        'date_of_birth' => '2003-05-14',
    ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Alice Sharma');

    $this->assertDatabaseHas('students', ['email' => 'alice@example.com']);
});

test('student creation validates the request', function () {
    $this->postJson('/api/students', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone']);
});

test('student email must be unique', function () {
    createStudent();

    $this->postJson('/api/students', [
        'name' => 'Bob Sharma',
        'email' => 'alice@example.com',
        'phone' => '9800000002',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email');
});

test('a student can be shown', function () {
    $student = createStudent();

    $this->getJson("/api/students/{$student->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $student->id);
});

test('a student can be updated', function () {
    $student = createStudent();

    $this->putJson("/api/students/{$student->id}", [
        'name' => 'Alice Sharma',
        'email' => 'alice@example.com',
        'phone' => '9811111111',
        'address' => 'Lalitpur',
        'date_of_birth' => '2003-05-14',
    ])
        ->assertOk()
        ->assertJsonPath('data.phone', '9811111111')
        ->assertJsonPath('data.address', 'Lalitpur');
});

test('a student can be deleted', function () {
    $student = createStudent();

    $this->deleteJson("/api/students/{$student->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

test('an unknown student returns not found', function () {
    $this->getJson('/api/students/99999')
        ->assertNotFound();
});
