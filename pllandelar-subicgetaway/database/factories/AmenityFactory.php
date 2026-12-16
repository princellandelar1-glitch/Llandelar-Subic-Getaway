<?php

namespace Database\Factories;

use App\Models\Amenity;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Amenity>
 */
class AmenityFactory extends Factory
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
            'title' => fake()->randomElement([
                'Swimming Pool',
                'Wi-Fi Access',
                'On-site Dining',
                'Parking',
            ]),
            'description' => fake()->sentence(),
            'image' => null,
        ];
    }
}
