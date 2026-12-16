@extends('layouts.public')

@section('title', 'Hotels & Restaurants | Subic Getaway')

@section('banner')
    @include('partials.banner', [
        'bannerImage' => 'images/Hotels and restaurant/luxury_hotel_exterior.jpg',
        'bannerAlt' => 'Hotels Banner',
    ])
@endsection

@section('content')
    <main class="page-layout">
        <div class="content-left">
            @include('partials.form-feedback')

            <h1>Hotel &amp; Restaurants in Subic</h1>

            @forelse($hotels ?? [] as $hotel)
                <article>
                    <h2>{{ $hotel->name }}</h2>
                    <img src="{{ $hotel->image_url }}" alt="{{ $hotel->name }}" class="content-img">
                    <p>{{ $hotel->description }}</p>
                    <p>
                        {{ $hotel->rooms_count ?? $hotel->rooms->count() }}
                        {{ \Illuminate\Support\Str::plural('Room', $hotel->rooms_count ?? $hotel->rooms->count()) }}
                        &bull;
                        {{ $hotel->amenities_count ?? $hotel->amenities->count() }}
                        {{ \Illuminate\Support\Str::plural('Amenity', $hotel->amenities_count ?? $hotel->amenities->count()) }}
                    </p>
                    <a href="{{ route('hotels.show', $hotel) }}">Read More</a>
                </article>
            @empty
                <article>
                    <h2>Hotels Near the Bay</h2>
                    <img src="{{ asset('images/Hotels and restaurant/luxury_hotel_exterior.jpg') }}" alt="Luxury Hotel Exterior" class="content-img">
                    <p>No hotels have been added yet. Hotels managed in the admin panel will appear here.</p>
                </article>
            @endforelse

            <article>
                <h2>Local Dining and Cafes</h2>
                <img src="{{ asset('images/Hotels and restaurant/cozy_restaurant.jpg') }}" alt="Cozy Restaurant" class="content-img">
                <p>
                    Take a break at one of Subic's restaurants or cafes. Whether
                    you're meeting friends or refueling after a day outdoors, a
                    relaxed meal is an easy part of a bay-side getaway.
                </p>
                <p>
                    Check menus, opening hours, and booking requirements directly
                    with the restaurant.
                </p>
                <a href="{{ route('contact') }}">Read More</a>
            </article>

            <article>
                <h2>Resorts for a Relaxing Break</h2>
                <img src="{{ asset('images/Hotels and restaurant/resort_swimming_pool.jpg') }}" alt="Resort Swimming Pool" class="content-img">
                <p>
                    Make room in your itinerary for a slower day by the pool. A resort
                    stay can bring downtime and recreation together, whether you're
                    traveling with family or looking for a restful escape.
                </p>
                <p>
                    Ask about pool access, guest policies, and available facilities
                    before making a reservation.
                </p>
                <a href="{{ route('contact') }}">Read More</a>
            </article>
        </div>

        <aside class="sidebar-right">
            @include('partials.booking-form')
        </aside>
    </main>
@endsection
