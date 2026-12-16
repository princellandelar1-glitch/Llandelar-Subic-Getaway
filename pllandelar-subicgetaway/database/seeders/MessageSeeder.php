<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Message::firstOrCreate(
            [
                'email' => 'sample.guest@example.com',
                'subject' => 'Subic Bay travel inquiry',
            ],
            [
                'name' => 'Sample Guest',
                'message' => "Location: Olongapo City\nDestination: Subic Bay\nArrival: 2026-12-20\nReturn: 2026-12-23\nAdults: 2\nChildren: 0\nActivities: swimming, kayaking\nOther: None\nTelephone: 0917 000 0000\nPreferred contact: email",
            ],
        );
    }
}
