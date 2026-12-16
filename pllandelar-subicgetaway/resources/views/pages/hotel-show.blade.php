@extends('layouts.public')

@section('title', $hotel->name . ' | Subic Getaway')

@section('banner')
    @include('partials.banner', [
        'bannerImage' => 'images/hotel page/Hotel_Featured.jpg',
        'bannerAlt' => 'Hotel Featured',
    ])
@endsection

@section('content')
    <main class="page-layout">
        <div class="content-left">
            @include('partials.form-feedback')

            <h1>{{ $hotel->name }}</h1>
            <h2>Comfortable Stays in Subic</h2>
            <img src="{{ $hotel->image_url }}" alt="{{ $hotel->name }}" class="content-img">
            <p>{{ $hotel->description }}</p>
            <p>
                Before booking, compare location, room features, dining options, and
                access to the places on your itinerary. Contact the property directly
                to confirm current rates, availability, and check-in details.
            </p>

            <section>
                <h2>Features and Amenities</h2>
                @forelse($hotel->amenities as $amenity)
                    <article>
                        <h3>{{ $amenity->title }}</h3>
                        @if($amenity->image)
                            <img src="{{ $amenity->image_url }}" alt="{{ $amenity->title }}" class="content-img">
                        @endif
                        <p>{{ $amenity->description }}</p>
                    </article>
                @empty
                    <p>No amenities have been added for this hotel yet.</p>
                @endforelse
            </section>

            <section>
                <h2>Rooms</h2>
                @forelse($hotel->rooms as $room)
                    <article>
                        <h3>{{ $room->name }}</h3>
                        <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="content-img">
                        <p>{{ $room->description }}</p>
                        <p>Listed rate: PHP {{ number_format((float) $room->price, 2) }}</p>
                    </article>
                @empty
                    <p>No rooms have been added for this hotel yet.</p>
                @endforelse
            </section>
        </div>

        <aside class="sidebar-right">
            @include('partials.booking-form')
        </aside>
    </main>
@endsection
