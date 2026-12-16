<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminHotelControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_hotel_with_uploaded_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $image = UploadedFile::fake()->createWithContent(
            'hotel.jpg',
            (string) file_get_contents(public_path('images/placeholder.jpg')),
        );

        $response = $this->actingAs($admin)->post(route('admin.hotels.store'), [
            'name' => 'Bay View Inn',
            'description' => 'A fictional bay-side stay.',
            'image' => $image,
        ]);

        $hotel = Hotel::where('name', 'Bay View Inn')->firstOrFail();

        $response->assertRedirectToRoute('admin.hotels.index');
        $response->assertSessionHas('success', 'Hotel added.');
        $this->assertModelExists($hotel);
        Storage::disk('public')->assertExists($hotel->image);
    }

    public function test_admin_can_update_hotel_without_replacing_image(): void
    {
        $admin = User::factory()->admin()->create();
        $hotel = Hotel::factory()->create(['name' => 'Old Name']);

        $response = $this->actingAs($admin)->put(route('admin.hotels.update', $hotel), [
            'name' => 'New Name',
            'description' => 'Updated description.',
        ]);

        $response->assertRedirectToRoute('admin.hotels.index');
        $this->assertDatabaseHas('hotels', [
            'id' => $hotel->id,
            'name' => 'New Name',
            'description' => 'Updated description.',
        ]);
    }

    public function test_admin_can_delete_hotel(): void
    {
        $admin = User::factory()->admin()->create();
        $hotel = Hotel::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.hotels.destroy', $hotel));

        $response->assertRedirectToRoute('admin.hotels.index');
        $this->assertModelMissing($hotel);
    }

    public function test_store_rejects_hotel_without_name(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.hotels.store'), [
            'description' => 'Missing the hotel name.',
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseMissing('hotels', ['description' => 'Missing the hotel name.']);
    }
}
