<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EnsureUserIsAdminTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_page(): void
    {
        $response = $this->get(route('admin.hotels.index'));

        $response->assertRedirectToRoute('login');
    }

    public function test_non_admin_user_is_forbidden_from_admin_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.hotels.index'));

        $response->assertForbidden();
    }

    public function test_non_admin_user_is_forbidden_from_every_admin_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        foreach ([
            'admin.hotels.index',
            'admin.amenities.index',
            'admin.rooms.index',
            'admin.bookings.index',
        ] as $routeName) {
            $this->get(route($routeName))->assertForbidden();
        }
    }

    public function test_admin_user_can_view_admin_page(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.hotels.index'));

        $response->assertOk();
    }
}
