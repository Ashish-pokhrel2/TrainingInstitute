<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchPaginationTest extends TestCase
{
    use RefreshDatabase;

    private function course(User $u, string $name)
    {
        return $u->courses()->create([
            'name' => $name, 'duration' => 1, 'fee' => 1, 'difficulty' => 'Easy', 'is_active' => true,
        ]);
    }

    public function test_course_search_is_scoped_to_owner_and_admin_sees_all(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->course($a, 'Laravel Basics');
        $this->course($a, 'Python');
        $this->course($b, 'Laravel Advanced');

        $names = fn ($r) => collect($r->json())->pluck('name')->all();

        $r = $this->actingAs($a)->getJson('/courses/search?search=laravel')->assertOk();
        $this->assertSame(['Laravel Basics'], $names($r));
        $this->assertCount(2, $this->actingAs($a)->getJson('/courses/search')->json());
        $this->assertSame([], $this->actingAs($a)->getJson('/courses/search?search=nothing')->json());
        $this->assertCount(2, $this->actingAs($admin)->getJson('/courses/search?search=laravel')->json());
    }

    public function test_search_routes_require_login(): void
    {
        $this->getJson('/courses/search')->assertUnauthorized();
        $this->getJson('/students/data')->assertUnauthorized();
    }

    public function test_students_index_does_not_query_students_and_data_paginates(): void
    {
        for ($i = 1; $i <= 23; $i++) {
            Student::create(['name' => "Student $i", 'email' => "s$i@example.com", 'phone' => '123']);
        }
        $this->actingAs(User::factory()->create());

        $this->get('/students')->assertOk()->assertDontSee('Student 1<');

        $p1 = $this->getJson('/students/data?page=1')->assertOk();
        $this->assertCount(10, $p1['students']);
        $this->assertSame(3, $p1['last_page']);
        $this->assertSame(1, $p1['current_page']);
        $this->assertCount(3, $this->getJson('/students/data?page=3')['students']);

        $s = $this->getJson('/students/data?search=Student 2&page=1');
        $this->assertSame(1, $s['last_page']); // Student 2, 20-23
        $this->assertCount(5, $s['students']);
        $this->assertSame([], $this->getJson('/students/data?search=zzz')['students']);
    }
}
