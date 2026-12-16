@extends('layouts.public')

@section('title', 'News & Events | Subic Getaway')

@section('banner')
    @include('partials.banner', [
        'bannerImage' => 'images/News and events/Subic_spot.jpg',
        'bannerAlt' => 'Subic Spot',
    ])
@endsection

@section('content')
    <main class="page-layout">
        <div class="content-left">
            @include('partials.form-feedback')

            <section>
                <article>
                    <h1>News &amp; Events</h1>
                    <h2>Plan Around Local Events</h2>
                    <img src="{{ asset('images/News and events/outdoor_festival_event.jpg') }}" alt="Outdoor Festival Event" class="content-img">
                    <p>
                        Festivals and community activities can make a visit feel extra
                        special. If an event is part of your trip, confirm its date,
                        venue, and entry details before traveling.
                    </p>
                    <p>
                        Event programs change throughout the year. Check official local
                        announcements and venue updates for the latest information.
                    </p>
                    <a href="{{ route('contact') }}">Read More</a>
                </article>
            </section>

            <section>
                <article>
                    <h2>Take a Break for a Good Meal</h2>
                    <img src="{{ asset('images/News and events/cozy_restaurant.jpg') }}" alt="Cozy Restaurant" class="content-img">
                    <p>
                        Make dining part of the day, not just a stop between activities.
                        Subic's restaurants and cafes offer welcoming places to gather,
                        take a breather, and plan what to explore next.
                    </p>
                    <p>
                        Opening hours and menus vary by venue, so check ahead when making
                        plans.
                    </p>
                    <a href="{{ route('hotels-resto') }}">Read More</a>
                </article>
            </section>

            <section class="testimonials">
                <h2>Simple Ideas for Your Itinerary</h2>
                <div>
                    <p>Pair a morning outdoors with a relaxed afternoon near the bay.</p>
                    <p>Trip idea: Leave time for the journey between stops.</p>
                </div>
                <div>
                    <p>Check local event announcements before your trip to see what is happening during your visit.</p>
                    <p>Trip idea: Confirm schedules with each venue.</p>
                </div>
                <a href="{{ route('contact') }}">Plan Your Subic Getaway</a>
            </section>
        </div>

        <aside class="sidebar-right">
            @include('partials.booking-form')
        </aside>
    </main>
@endsection
