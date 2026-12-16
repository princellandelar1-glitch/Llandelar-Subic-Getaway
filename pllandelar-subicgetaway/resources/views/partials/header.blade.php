<header>
    <a href="{{ route('home') }}" class="logo-link">
        <div class="logo">
            <img src="{{ asset('images/For my logo/my logo.jfif') }}" alt="Subic Getaway Logo" width="50" height="50">
            <span class="logo-text">Subic Getaway</span>
        </div>
    </a>

    <nav>
        <ul>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('hotels-resto') }}">Hotels &amp; Restaurants</a></li>
            <li><a href="{{ route('attractions') }}">Attractions</a></li>
            <li><a href="{{ route('news-event') }}">News &amp; Events</a></li>
            <li><a href="{{ route('contact') }}">Contact Us</a></li>
            @include('partials.auth-links')
        </ul>
    </nav>
</header>
