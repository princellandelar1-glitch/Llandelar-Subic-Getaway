@extends('layouts.public')

@section('title', 'Attractions | Subic Getaway')

@section('banner')
    @include('partials.banner', [
        'bannerImage' => 'images/Attractions/Attraction 1.avif',
        'bannerAlt' => 'Attractions Banner',
    ])
@endsection

@section('content')
    <main class="page-layout">
        <div class="content-left">
            @include('partials.form-feedback')

            <h1>Attractions in Subic</h1>

            <section>
                <article>
                    <div class="item-row">
                        <div class="item-image-col">
                            <div class="item-image">
                                <img src="{{ asset('images/Attractions/Attraction 1.avif') }}" alt="Attraction 1">
                            </div>
                            <a href="{{ route('contact') }}">Read More</a>
                        </div>
                        <div class="item-desc">
                            <h2>Explore Subic's Forest Trails</h2>
                            <p>
                                Take in the cooler air and lush greenery of Subic's forested
                                surroundings. A guided nature walk is a refreshing way to slow
                                down, enjoy the scenery, and learn more about the local landscape.
                            </p>
                            <p>
                                Ask local guides about trail conditions, access, and what to
                                bring before setting out.
                            </p>
                        </div>
                    </div>
                </article>
            </section>

            <section>
                <article>
                    <div class="item-row">
                        <div class="item-image-col">
                            <div class="item-image">
                                <img src="{{ asset('images/Attractions/Attraction 2.jpg') }}" alt="Attraction 2">
                            </div>
                            <a href="{{ route('contact') }}">Read More</a>
                        </div>
                        <div class="item-desc">
                            <h2>Enjoy the Subic Bay Waterfront</h2>
                            <p>
                                Make time for the bay's waterfront views and watch the boats
                                move across the harbor. It is an easy way to enjoy Subic's
                                coastal character and take a relaxed break between activities.
                            </p>
                            <p>
                                Check local access and activity options before your visit;
                                conditions may change with the weather.
                            </p>
                        </div>
                    </div>
                </article>
            </section>

            <section>
                <article>
                    <div class="item-row">
                        <div class="item-image-col">
                            <div class="item-image">
                                <img src="{{ asset('images/Attractions/Attraction 3.jpg') }}" alt="Attraction 3">
                            </div>
                            <a href="{{ route('contact') }}">Read More</a>
                        </div>
                        <div class="item-desc">
                            <h2>Find a Local Event</h2>
                            <p>
                                Community gatherings and seasonal events can add a lively
                                moment to a Subic trip. Look out for performances, markets,
                                and activities hosted at local venues during your stay.
                            </p>
                            <p>
                                Event dates and programs vary throughout the year, so confirm
                                schedules with the venue or local tourism channels.
                            </p>
                        </div>
                    </div>
                </article>
            </section>
        </div>

        <aside class="sidebar-right">
            @include('partials.booking-form')
        </aside>
    </main>
@endsection
