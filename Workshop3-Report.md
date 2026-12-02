# Workshop 3 — REST API for the Training Institute

**Name:** Ashish Pokhrel  
**Module:** 6CS056 Full Stack Development  
**Branch:** Workshop3  
**GitHub URL:** https://github.com/Ashish-pokhrel2/TrainingInstitute/tree/Workshop3

## 1. Introduction

The Training Institute application built in Workshops 1 and 2 is a server-rendered MVC
web application. Workshop 3 extends the same backend with a REST API so a mobile
application can consume the same data.

The API reuses the existing Eloquent models but keeps API logic separate from the web
controllers:

- API controllers live in `app/Http/Controllers/Api`
- Validation lives in dedicated Form Request classes under `app/Http/Requests/Student`
  and `app/Http/Requests/Course`
- Responses are shaped by Eloquent API Resources under `app/Http/Resources`
- Routes are registered in `routes/api.php` with `Route::apiResource()`

## 2. Setup

### 2.1 Branch

```bash
git switch Workshop2
git switch -c Workshop3
```

### 2.2 Install the API component

```bash
php artisan install:api
php artisan migrate
```

This installed Laravel Sanctum, published `config/sanctum.php`, created
`routes/api.php`, registered the API routes in `bootstrap/app.php`, and added the
`personal_access_tokens` migration.

## 3. Implementation

### 3.1 Form Requests

| File | Purpose |
| --- | --- |
| `app/Http/Requests/Student/StoreStudentRequest.php` | Create-student validation, including unique email |
| `app/Http/Requests/Student/UpdateStudentRequest.php` | Update-student validation, ignoring the current student's email |
| `app/Http/Requests/Course/StoreCourseRequest.php` | Create-course validation |
| `app/Http/Requests/Course/UpdateCourseRequest.php` | Update-course validation |

Validation rules:

- **Student:** `name` required, `email` required/unique, `phone` required,
  `address` nullable, `date_of_birth` nullable date
- **Course:** `name` required, `description` nullable, `duration` required integer ≥ 1,
  `fee` required numeric ≥ 0, `difficulty` one of `Easy|Medium|Hard`,
  `is_active` boolean

### 3.2 API Resources

`StudentResource` returns `id`, `name`, `email`, `phone`, `address`,
`date_of_birth` (formatted `Y-m-d`) and the computed `age`.

`CourseResource` returns `id`, `name`, `description`, `duration`, `fee`,
`difficulty` and `is_active`.

Both resources wrap single records in a `data` key and collections inside
`data: []`, which is Laravel's standard JSON Resource format.

### 3.3 API Controllers

`Api\StudentController` and `Api\CourseController` implement the five REST actions:

| Action | Method | Status code | Response |
| --- | --- | --- | --- |
| List | `GET /api/students`, `GET /api/courses` | `200 OK` | Resource collection |
| Create | `POST /api/students`, `POST /api/courses` | `201 Created` | Created resource |
| Show | `GET /api/students/{id}`, `GET /api/courses/{id}` | `200 OK` | Single resource |
| Update | `PUT/PATCH /api/students/{id}`, `PUT/PATCH /api/courses/{id}` | `200 OK` | Updated resource |
| Delete | `DELETE /api/students/{id}`, `DELETE /api/courses/{id}` | `204 No Content` | Empty body |

Validation failures return `422 Unprocessable Content` with a JSON `errors` object.
Unknown IDs return `404 Not Found`.

### 3.4 Routes

```php
Route::apiResource('students', StudentController::class);
Route::apiResource('courses', CourseController::class);
```

`php artisan route:list --path=api` output:

```
GET|HEAD  api/courses ................ courses.index › Api\CourseController@index
POST      api/courses ................ courses.store › Api\CourseController@store
GET|HEAD  api/courses/{course} ....... courses.show › Api\CourseController@show
PUT|PATCH api/courses/{course} ....... courses.update › Api\CourseController@update
DELETE    api/courses/{course} ....... courses.destroy › Api\CourseController@destroy
GET|HEAD  api/students ............... students.index › Api\StudentController@index
POST      api/students ............... students.store › Api\StudentController@store
GET|HEAD  api/students/{student} ..... students.show › Api\StudentController@show
PUT|PATCH api/students/{student} ..... students.update › Api\StudentController@update
DELETE    api/students/{student} ..... students.destroy › Api\StudentController@destroy
```

## 4. Testing

The application was served with `php artisan serve` and every endpoint was exercised
against `http://127.0.0.1:8000/api`. Screenshots below show the request, request body,
HTTP status and JSON response for each endpoint, including validation failures and
deletion.

### 4.1 Student endpoints

![Student API testing](report/student-api.png)

### 4.2 Course endpoints

![Course API testing](report/course-api.png)

### 4.3 Automated tests

Feature tests were added in `tests/Feature/StudentApiTest.php` and
`tests/Feature/CourseApiTest.php`.

```bash
php artisan test
```

Result:

```
Tests:    18 passed (52 assertions)
Duration: 0.40s
```

## 5. Deliverables Checklist

- [x] API component installed (`php artisan install:api`, Sanctum, `routes/api.php`)
- [x] REST API controller for students (`Api\StudentController`)
- [x] REST API controller for courses (`Api\CourseController`)
- [x] Routes registered in `routes/api.php`
- [x] Validation extracted into Form Request classes
- [x] Eloquent API Resources used for JSON responses
- [x] Correct status codes (`200`, `201`, `204`, `404`, `422`)
- [x] API tested end-to-end with screenshots
- [x] Code pushed to the Workshop3 branch
