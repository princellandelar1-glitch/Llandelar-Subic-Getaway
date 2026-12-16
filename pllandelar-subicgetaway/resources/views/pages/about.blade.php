@extends('layouts.public')

@section('title', 'About Us | Subic Getaway')

@section('banner')
    @include('partials.banner', [
        'bannerImage' => 'images/About us/subic bay coastal view.avif',
        'bannerAlt' => 'Subic Bay Coastal View',
    ])
@endsection

@section('content')
    <main class="page-layout">
        <div class="content-left">
            @include('partials.form-feedback')

            <h1>About Us</h1>
            <div class="about-image">
                <img src="{{ asset('images/About us/resort hospitality.avif') }}" alt="Resort Hospitality">
            </div>
            <p>Subic Getaway is a visitor's guide to the places, stays, and experiences that make a trip to Subic Bay memorable. Use these pages to discover local attractions, browse accommodation and dining ideas, and start planning a trip at your own pace.</p>
            <p>Whether you are visiting for a short break or a longer holiday, Subic brings together coastal scenery, outdoor activities, and places to relax. Check details such as opening hours, access, and availability with each venue before you travel.</p>
            <h2>About Subic Bay</h2>
            <p>Subic Bay is a coastal destination in Zambales, known for its deep-water harbor and surrounding shoreline. The area developed from a former U.S. naval base into the Subic Bay Freeport Zone, bringing together business, recreation, and visitor services.</p>
            <p>Today, visitors can build an itinerary around the bay, nearby forests, local dining, and resort stays. Conditions and schedules can vary, so confirm current information with official local sources and individual attractions when planning your visit.</p>
        </div>

        <aside class="sidebar-right">
            @include('partials.booking-form')
        </aside>
    </main>
@endsection
