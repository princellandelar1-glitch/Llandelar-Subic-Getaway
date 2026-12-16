<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Hotel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $hotelId = Hotel::where('name', 'Hotels Near the Bay')->value('id')
            ?? Hotel::query()->value('id');

        if (! $hotelId) {
            return;
        }

        Booking::firstOrCreate(
            [
                'guest_email' => 'sample.guest@example.com',
                'check_in' => '2026-12-20',
            ],
            [
                'hotel_id' => $hotelId,
                'room_id' => null,
                'guest_name' => 'Sample Guest',
                'check_out' => '2026-12-23',
                'guests' => 2,
                'notes' => "Destination: Subic Bay\nContact number: 0917 000 0000\nPreferred contact: email",
            ],
        );
    }
}
