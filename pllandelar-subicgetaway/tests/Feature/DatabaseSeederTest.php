<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeder_creates_admin_and_demo_content(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', [
            'email' => 'admin@subicgetaway.test',
            'is_admin' => 1,
        ]);
        $this->assertDatabaseHas('hotels', ['name' => 'Bayview Lodge']);
        $this->assertDatabaseHas('amenities', ['title' => 'Swimming Pool']);
        $this->assertDatabaseHas('rooms', ['name' => 'Deluxe Bay Room']);
        $this->assertDatabaseHas('bookings', ['guest_email' => 'sample.guest@example.com']);
        $this->assertDatabaseHas('messages', ['email' => 'sample.guest@example.com']);
    }
}
