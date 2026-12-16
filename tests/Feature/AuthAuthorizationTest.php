<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function course(User $owner): Course
    {
        return $owner->courses()->create([
            'name' => 'Laravel', 'description' => 'x', 'duration' => 4,
            'fee' => 100, 'difficulty' => 'Easy', 'is_active' => true,
        ]);
    }

    private function payload(array $over = []): array
    {
        return array_merge([
            'name' => 'Jane', 'email' => 'jane@example.com',
            'password' => 'Secret@123', 'password_confirmation' => 'Secret@123',
        ], $over);
    }

    public function test_register_success_with_default_role_and_hashed_password(): void
    {
        $this->post('/register', $this->payload())->assertRedirect(route('courses.index'));
        $this->assertAuthenticated();
        $user = User::where('email', 'jane@example.com')->first();
        $this->assertSame('user', $user->role);
        $this->assertNotSame('Secret@123', $user->password);
        $this->assertTrue(Hash::check('Secret@123', $user->password));
    }

    public function test_register_cannot_set_admin_role(): void
    {
        $this->post('/register', $this->payload(['role' => 'admin']));
        $this->assertSame('user', User::first()->role);
    }

    public function test_register_validation(): void
    {
        User::factory()->create(['email' => 'jane@example.com']);
        $this->post('/register', $this->payload())->assertSessionHasErrors('email');
        $this->post('/register', $this->payload(['email' => 'bad']))->assertSessionHasErrors('email');
        $this->post('/register', [])->assertSessionHasErrors(['name', 'email', 'password']);
        $this->post('/register', $this->payload(['email' => 'n@e.com', 'password_confirmation' => 'x']))
            ->assertSessionHasErrors('password');
    }

    public function test_login_logout_and_session_regeneration(): void
    {
        $user = User::factory()->create(['password' => 'Secret@123']);
        $this->get('/login');
        $old = session()->getId();
        $this->post('/login', ['email' => $user->email, 'password' => 'Secret@123'])
            ->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($old, session()->getId());

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get('/courses')->assertRedirect(route('login'));
    }

    public function test_invalid_login_is_generic(): void
    {
        $user = User::factory()->create();
        $a = $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        $b = $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong']);
        $a->assertSessionHasErrors('email');
        $this->assertSame(session('errors')->first('email'), session('errors')->first('email'));
        $this->assertGuest();
        $this->assertEquals(
            $a->getSession()->get('errors')->first('email'),
            $b->getSession()->get('errors')->first('email')
        );
    }

    public function test_protected_routes_require_login(): void
    {
        foreach (['/courses', '/courses/create', '/students', '/students/create'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_owner_isolation_and_owner_id(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $course = $this->course($a);

        $this->actingAs($b);
        $this->get("/courses/{$course->id}")->assertForbidden();
        $this->get("/courses/{$course->id}/edit")->assertForbidden();
        $this->put("/courses/{$course->id}", $course->toArray())->assertForbidden();
        $this->delete("/courses/{$course->id}")->assertForbidden();
        $this->get('/courses')->assertDontSee('Laravel');

        $this->post('/courses', [
            'name' => 'Mine', 'duration' => 2, 'fee' => 5, 'difficulty' => 'Easy',
            'is_active' => 1, 'user_id' => $a->id,
        ]);
        $this->assertSame($b->id, Course::where('name', 'Mine')->first()->user_id);
    }

    public function test_admin_manages_everything_and_students_are_shared(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $this->course(User::factory()->create());

        $this->actingAs($admin);
        $this->get('/courses')->assertSee('Laravel');
        $this->get("/courses/{$course->id}/edit")->assertOk();
        $this->delete("/courses/{$course->id}")->assertRedirect();
        $this->assertModelMissing($course);

        $this->actingAs(User::factory()->create())->get('/students')->assertOk();
    }
}
