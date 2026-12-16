<?php

namespace Database\Seeders;

use App\Models\Hotel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $hotels = [
            [
                'name' => 'Hotels Near the Bay',
                'description' => 'Find a comfortable base for exploring Subic, with hotel options for weekend breaks, family trips, and longer stays. Contact each property to confirm room availability, current rates, and included services.',
                'image' => 'images/Hotels and restaurant/luxury_hotel_exterior.jpg',
            ],
            [
                'name' => 'Local Dining and Cafes',
                'description' => "Take a break at one of Subic's restaurants or cafes. Whether you're meeting friends or refueling after a day outdoors, a relaxed meal is an easy part of a bay-side getaway. Check menus, opening hours, and booking requirements directly with the restaurant.",
                'image' => 'images/Hotels and restaurant/cozy_restaurant.jpg',
            ],
            [
                'name' => 'Resorts for a Relaxing Break',
                'description' => "Make room in your itinerary for a slower day by the pool. A resort stay can bring downtime and recreation together, whether you're traveling with family or looking for a restful escape. Ask about pool access, guest policies, and available facilities before making a reservation.",
                'image' => 'images/Hotels and restaurant/resort_swimming_pool.jpg',
            ],
        ];

        foreach ($hotels as $hotel) {
            Hotel::firstOrCreate(['name' => $hotel['name']], $hotel);
        }
    }
}
