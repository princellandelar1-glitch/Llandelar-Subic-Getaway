<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Subic Getaway</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="admin-brand"><strong>Subic Getaway Admin</strong></a>
        <nav>
            <a href="{{ route('admin.hotels.index') }}">Hotels</a>
            <a href="{{ route('admin.amenities.index') }}">Features &amp; Amenities</a>
            <a href="{{ route('admin.rooms.index') }}">Rooms</a>
            <a href="{{ route('admin.bookings.index') }}">Bookings</a>
            <a href="{{ route('home') }}">View Public Site</a>
            <form action="{{ route('logout') }}" method="post" class="admin-logout-form">
                @csrf
                <button type="submit" class="btn btn-secondary">Log Out</button>
            </form>
        </nav>
    </header>

    <div class="container">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            @yield('content')
        </div>
    </div>

    <footer>
        This website is for educational purposes only. Most or all content is fictional and should not be used for travel planning, bookings, or payments.
    </footer>
</body>
</html>
