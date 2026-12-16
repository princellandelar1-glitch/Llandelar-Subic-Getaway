@extends('layouts.public')

@section('title', 'Subic Getaway')

@section('banner')
    @include('partials.banner', [
        'bannerImage' => 'images/HOme page/home page 1.jpg',
        'bannerAlt' => 'Home Banner',
    ])
@endsection

@section('content')
    <main class="page-layout">
        <div class="content-left">
            @include('partials.form-feedback')

            <section>
                <article>
                    <h1>Must-See Places in Subic</h1>
                    <img src="{{ asset('images/Attractions/Attraction 1.avif') }}" alt="Attractions in Subic">
                    <p>
                        From calm shoreline views to forested trails, Subic offers plenty
                        of ways to enjoy the outdoors. Explore the bay, discover local
                        attractions, and make room in your itinerary for a slower day by
                        the water.
                    </p>
                    <p>
                        Browse our attraction guide to find ideas for your next visit and
                        choose the experiences that best suit your group.
                    </p>
                    <a href="{{ route('attractions') }}">Read More</a>
                </article>
            </section>

            <section>
                <article>
                    <h2>Where to Eat When You're in Subic</h2>
                    <img src="{{ asset('images/Hotels and restaurant/cozy_restaurant.jpg') }}" alt="Cozy Restaurant">
                    <p>
                        Take a break between sightseeing and enjoy a meal at one of the
                        area's cafes or restaurants. Subic's dining spots offer a relaxed
                        place to gather, recharge, and plan the rest of your day.
                    </p>
                    <p>
                        See our guide to hotels and restaurants for ideas on where to stay
                        and dine during your getaway.
                    </p>
                    <a href="{{ route('hotels-resto') }}">Read More</a>
                </article>
                <a href="{{ route('hotels-resto') }}" class="btn-read-article">Read More Article</a>
            </section>

            <section class="testimonials">
                <h2>Make the Most of Your Visit</h2>
                <div>
                    <p>Start with the experience you want most, whether that is time by the bay, an outdoor adventure, or a relaxed meal.</p>
                    <p>Trip idea: Plan your day around one main activity.</p>
                </div>
                <div>
                    <p>Leave some space in your schedule for a scenic stop or an unhurried afternoon at your hotel or resort.</p>
                    <p>Trip idea: Check opening hours before you set out.</p>
                </div>
                <a href="{{ route('contact') }}" class="btn-read-testimonials">Plan Your Subic Getaway</a>
            </section>
        </div>

        <aside class="sidebar-right">
            @include('partials.booking-form')
        </aside>
    </main>
@endsection
