@extends('layouts.auth')

@section('title', 'Log In | Subic Getaway')

@section('content')
    <section class="auth-shell">
        <div class="auth-visual">
            <img src="{{ asset('images/HOme page/home page 2.jpg') }}" alt="Subic Bay shoreline">
            <div class="auth-visual-caption">
                <span class="auth-eyebrow">SUBIC GETAWAY</span>
                <h1>Your next bay-side stay starts here.</h1>
                <p>Sign in to send booking requests and keep your travel details in one place.</p>
            </div>
        </div>

        <div class="auth-panel">
            <section class="auth-card">
                <h2>Welcome back</h2>
                <p class="auth-subtitle">Log in with your guest account to continue.</p>

                @include('partials.form-feedback')

                <form action="{{ route('login') }}" method="post">
                    @csrf

                    <div class="form-group">
                        <label for="login-email">Email Address</label>
                        <input type="email" id="login-email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="login-password">Password</label>
                        <input type="password" id="login-password" name="password" autocomplete="current-password" required>
                    </div>

                    <button type="submit" class="submit-btn">Log In</button>
                </form>

                <p class="auth-switch">New guest? <a href="{{ route('register') }}">Create an account</a>.</p>
            </section>
        </div>
    </section>
@endsection
