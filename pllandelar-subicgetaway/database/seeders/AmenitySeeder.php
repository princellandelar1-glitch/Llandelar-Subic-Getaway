<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Hotel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $hotel = Hotel::where('name', 'Hotels Near the Bay')->first()
            ?? Hotel::query()->first();

        if (! $hotel) {
            return;
        }

        $amenities = [
            [
                'title' => 'Swimming Pool',
                'description' => 'Take a relaxing dip after a day exploring Subic Bay.',
                'image' => 'images/Hotels and restaurant/resort_swimming_pool.jpg',
            ],
            [
                'title' => 'Wi-Fi Access',
                'description' => 'Stay connected while planning the next stop on your itinerary.',
                'image' => null,
            ],
            [
                'title' => 'On-site Dining',
                'description' => 'Enjoy a casual meal without leaving the property.',
                'image' => 'images/Hotels and restaurant/cozy_restaurant.jpg',
            ],
        ];

        foreach ($amenities as $amenity) {
            Amenity::firstOrCreate(
                [
                    'hotel_id' => $hotel->id,
                    'title' => $amenity['title'],
                ],
                array_merge(['hotel_id' => $hotel->id], $amenity),
            );
        }
    }
}
