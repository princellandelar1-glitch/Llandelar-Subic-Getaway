<footer>
    <nav>
        <ul>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('hotels-resto') }}">Hotels &amp; Restaurants</a></li>
            <li><a href="{{ route('attractions') }}">Attractions</a></li>
            <li><a href="{{ route('news-event') }}">News &amp; Events</a></li>
            <li><a href="{{ route('contact') }}">Contact Us</a></li>
        </ul>
    </nav>

    <p>Copyright 2023 COMTEQ Computer &amp; Business College</p>
    <a href="tel:+639112345123">(+63) 911 234 5123 / 252 - 3335</a>

    <p class="site-disclaimer">
        This website is for educational purposes only. Most or all content is fictional and should not be used for travel planning, bookings, or payments.
    </p>

    <h3>Follow Us</h3>
    <p class="footer-socials">
        <img src="{{ asset('images/icons/call.png') }}" alt="Call-Icon">
        <img src="{{ asset('images/icons/email.png') }}" alt="Email-Icon">
        <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <img src="{{ asset('images/facebook.png') }}" alt="Facebook">
        </a>
        <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" aria-label="X / Twitter">
            <img src="{{ asset('images/twitter.png') }}" alt="X / Twitter">
        </a>
        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
            <img src="{{ asset('images/instagram.png') }}" alt="Instagram">
        </a>
        <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
            <img src="{{ asset('images/tiktok.png') }}" alt="TikTok">
        </a>
        <a href="mailto:customer_service@subicgetaway.com" aria-label="Email">
            <img src="{{ asset('images/mail.png') }}" alt="Email">
        </a>
    </p>
</footer>
