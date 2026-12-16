<?php

namespace Database\Factories;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'hotel_id' => Hotel::factory(),
            'name' => fake()->randomElement([
                'Standard Room',
                'Deluxe Room',
                'Family Suite',
            ]),
            'price' => fake()->randomFloat(2, 1500, 8000),
            'description' => fake()->sentence(),
            'image' => null,
        ];
    }
}
