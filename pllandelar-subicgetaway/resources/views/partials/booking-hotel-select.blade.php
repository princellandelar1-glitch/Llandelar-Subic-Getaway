@php($selectedHotelId = old('hotel_id', isset($hotel) ? $hotel->id : ''))

<label for="booking-hotel">Choose Hotel</label>
<select id="booking-hotel" name="hotel_id" required>
    <option value="">Select a hotel</option>
    @forelse($bookingHotels ?? [] as $bookingHotel)
        <option value="{{ $bookingHotel->id }}" @selected((string) $selectedHotelId === (string) $bookingHotel->id)>
            {{ $bookingHotel->name }}
        </option>
    @empty
        <option value="" disabled>No hotels are available yet</option>
    @endforelse
</select>
