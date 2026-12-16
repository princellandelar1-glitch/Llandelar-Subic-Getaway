@extends('layouts.auth')

@section('title', 'Create Guest Account | Subic Getaway')

@section('content')
    <section class="auth-shell auth-shell-simple">
        <div class="auth-panel">
            <section class="auth-card">
                <h2>Create Guest Account</h2>
                <p class="auth-subtitle">Register with your name, email address, and password.</p>

                @include('partials.form-feedback')

                <form action="{{ route('register') }}" method="post">
                    @csrf

                    <div class="form-group">
                        <label for="register-name">Name</label>
                        <input type="text" id="register-name" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="register-email">Email Address</label>
                        <input type="email" id="register-email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                    </div>

                    <div class="form-group">
                        <label for="register-password">Password</label>
                        <input type="password" id="register-password" name="password" minlength="8" autocomplete="new-password" required>
                        <small>Use at least 8 characters.</small>
                    </div>

                    <button type="submit" class="submit-btn">Register</button>
                </form>

                <p class="auth-switch">Already registered? <a href="{{ route('login') }}">Log in</a>.</p>
            </section>
        </div>
    </section>
@endsection
