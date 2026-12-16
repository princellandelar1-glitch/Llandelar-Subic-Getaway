<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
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

        $rooms = [
            [
                'name' => 'Deluxe Bay Room',
                'price' => 4500,
                'description' => 'A comfortable room with a restful setting for a weekend by the bay.',
                'image' => 'images/hotel page/luxury_hotel room.jpg',
            ],
            [
                'name' => 'Family Suite',
                'price' => 6800,
                'description' => 'Extra space for families traveling together in Subic.',
                'image' => 'images/hotel page/cozy_hotel.jpg',
            ],
            [
                'name' => 'Standard Room',
                'price' => 3200,
                'description' => 'A simple, cozy base for travelers planning a full day outdoors.',
                'image' => null,
            ],
        ];

        foreach ($rooms as $room) {
            Room::firstOrCreate(
                [
                    'hotel_id' => $hotel->id,
                    'name' => $room['name'],
                ],
                array_merge(['hotel_id' => $hotel->id], $room),
            );
        }
    }
}
