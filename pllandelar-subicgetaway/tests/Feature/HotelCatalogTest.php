<?php

namespace Tests\Feature;

use App\Models\Amenity;
use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class HotelCatalogTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_hotel_detail_renders_related_amenities_and_rooms(): void
    {
        $hotel = Hotel::factory()->create(['name' => 'Bay View Inn']);
        Amenity::factory()->for($hotel)->create(['title' => 'Swimming Pool']);
        Room::factory()->for($hotel)->create([
            'name' => 'Deluxe Room',
            'price' => 4500,
        ]);

        $response = $this->get(route('hotels.show', $hotel));

        $response->assertOk();
        $response->assertSee('Bay View Inn');
        $response->assertSee('Swimming Pool');
        $response->assertSee('Deluxe Room');
        $response->assertSee('4,500.00');
    }

    public function test_room_without_image_falls_back_to_placeholder(): void
    {
        $room = Room::factory()->make(['image' => null]);

        $this->assertSame(asset('images/placeholder.jpg'), $room->image_url);
    }

    public function test_static_image_path_uses_asset_url(): void
    {
        $hotel = Hotel::factory()->make([
            'image' => 'images/Hotels and restaurant/luxury_hotel_exterior.jpg',
        ]);

        $this->assertSame(
            asset('images/Hotels and restaurant/luxury_hotel_exterior.jpg'),
            $hotel->image_url,
        );
    }
}
