<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $checkIn = fake()->dateTimeBetween('+1 week', '+1 month');
        $checkOut = (clone $checkIn)->modify('+3 days');

        return [
            'hotel_id' => Hotel::factory(),
            'room_id' => null,
            'guest_name' => fake()->name(),
            'guest_email' => fake()->safeEmail(),
            'check_in' => $checkIn->format('Y-m-d'),
            'check_out' => $checkOut->format('Y-m-d'),
            'guests' => fake()->numberBetween(1, 4),
            'notes' => fake()->sentence(),
        ];
    }
}
