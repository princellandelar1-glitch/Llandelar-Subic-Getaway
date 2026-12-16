<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PublicSiteControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_booking_creates_record_and_shows_success(): void
    {
        $hotel = Hotel::factory()->create();

        $response = $this->post(route('bookings.store'), [
            'hotel_id' => $hotel->id,
            'full_name' => 'Juan Dela Cruz',
            'destination' => 'Subic Bay',
            'arrival_date' => '2026-12-20',
            'departure_date' => '2026-12-23',
            'adults' => 2,
            'children' => 1,
            'phone_number' => '09171234567',
            'email_address' => 'juan@example.com',
            'preferred_contact' => 'email',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Your booking request has been submitted!');
        $this->assertDatabaseHas('bookings', [
            'hotel_id' => $hotel->id,
            'guest_name' => 'Juan Dela Cruz',
            'guest_email' => 'juan@example.com',
            'check_in' => '2026-12-20',
            'check_out' => '2026-12-23',
            'guests' => 3,
            'notes' => "Destination: Subic Bay\nContact number: 09171234567\nPreferred contact: email",
        ]);
    }

    public function test_authenticated_booking_prefills_user_details(): void
    {
        $hotel = Hotel::factory()->create();
        $user = User::factory()->create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('bookings.create'));

        $response->assertOk();
        $response->assertSee('Jane Doe');
        $response->assertSee('jane@example.com');
    }

    public function test_valid_message_creates_record_and_shows_success(): void
    {
        $response = $this->post(route('messages.store'), [
            'full_name' => 'Maria Santos',
            'location' => 'Olongapo City',
            'destination' => 'Subic Bay',
            'arrival_date' => '2026-12-20',
            'departure_date' => '2026-12-23',
            'adults_count' => 2,
            'children_count' => 0,
            'activities' => ['swimming', 'kayaking'],
            'others' => 'None',
            'contact_number' => '09181234567',
            'email_address' => 'maria@example.com',
            'preferred_contact' => 'email',
            'message' => 'Please call in the evening.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Thank you! Your message has been sent.');
        $this->assertDatabaseHas('messages', [
            'name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'subject' => 'Subic Bay travel inquiry',
            'message' => "Location: Olongapo City\nDestination: Subic Bay\nArrival: 2026-12-20\nReturn: 2026-12-23\nAdults: 2\nChildren: 0\nActivities: swimming, kayaking\nOther: None\nTelephone: 09181234567\nPreferred contact: email\nAdditional notes: Please call in the evening.",
        ]);
    }
}
