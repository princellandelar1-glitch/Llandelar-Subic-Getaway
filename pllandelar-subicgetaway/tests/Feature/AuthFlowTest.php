<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_login_redirects_to_admin_panel(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
        ]);

        $response = $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirectToRoute('admin.hotels.index');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_regular_login_redirects_to_public_home(): void
    {
        $user = User::factory()->create([
            'email' => 'guest@example.com',
        ]);

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirectToRoute('home');
        $this->assertAuthenticatedAs($user);
    }

    public function test_register_form_only_requests_name_email_and_password(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
        $response->assertSee('name="name"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertDontSee('name="password_confirmation"', false);
        $response->assertDontSee('name="is_admin"', false);
    }

    public function test_registration_creates_a_regular_user_and_cannot_grant_admin_access(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'New Guest',
            'email' => 'new.guest@example.com',
            'password' => 'password123',
            'is_admin' => true,
        ]);

        $user = User::where('email', 'new.guest@example.com')->firstOrFail();

        $response->assertRedirectToRoute('home');
        $this->assertAuthenticatedAs($user);
        $this->assertFalse($user->is_admin);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'new.guest@example.com',
            'is_admin' => 0,
        ]);
        $this->get(route('admin.hotels.index'))->assertForbidden();
    }

    public function test_admin_can_move_between_public_site_and_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        $publicResponse = $this->get(route('home'));
        $adminResponse = $this->get(route('admin.hotels.index'));

        $publicResponse->assertOk();
        $publicResponse->assertSee(route('admin.hotels.index'));
        $adminResponse->assertOk();
        $adminResponse->assertSee('View Public Site');
        $adminResponse->assertSee(route('home'));
    }

    public function test_regular_user_does_not_see_admin_link_on_public_site(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertDontSee(route('admin.hotels.index'));
    }
}
