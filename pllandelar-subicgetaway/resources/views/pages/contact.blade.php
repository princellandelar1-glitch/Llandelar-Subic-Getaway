@extends('layouts.public')

@section('title', 'Contact Us | Subic Getaway')

@section('banner')
    @include('partials.banner', [
        'bannerImage' => 'images/HOme page/Home page 2.jpg',
        'bannerAlt' => 'Home Banner 2',
    ])
@endsection

@section('content')
    <main class="contact-page">
        @include('partials.form-feedback')

        <h1>Contact Us</h1>
        <p>Planning on that perfect getaway? Allow us to help you with it and save yourself a lot of time and effort usually associated with planning a trip. Just fill in this form below.</p>

        <form action="{{ route('messages.store') }}" method="post" class="contact-form">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="full-name">Your Name:</label>
                    <input type="text" id="full-name" name="full_name" value="{{ old('full_name') }}" autocomplete="name" required>
                </div>
                <div class="form-group">
                    <label for="location">Your Location:</label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="destination">Desired Destination:</label>
                    <input type="text" id="destination" name="destination" value="{{ old('destination') }}" required>
                </div>
                <div class="form-group">
                    <label for="arrival-date">Date of Arrival:</label>
                    <input type="date" id="arrival-date" name="arrival_date" value="{{ old('arrival_date') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="departure-date">Date of Return:</label>
                    <input type="date" id="departure-date" name="departure_date" value="{{ old('departure_date') }}" required>
                </div>
                <div class="form-group">
                    <label for="number-of-persons">Number of Persons:</label>
                    <div class="form-row-inner">
                        <input type="number" name="adults_count" value="{{ old('adults_count', 1) }}" placeholder="Adults" min="1" required>
                        <input type="number" name="children_count" value="{{ old('children_count', 0) }}" placeholder="Children" min="0">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="preferred-activities">Preferred Activities:</label>
                <div class="form-row-inner activities" id="preferred-activities">
                    @foreach(['swimming' => 'Swimming', 'surfing' => 'Surfing', 'kayaking' => 'Kayaking', 'diving' => 'Diving'] as $value => $label)
                        <label class="checkbox-label">
                            <input type="checkbox" name="activities[]" value="{{ $value }}" @checked(in_array($value, old('activities', [])))> {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="others">Others:</label>
                    <input type="text" id="others" name="others" value="{{ old('others') }}">
                </div>
                <div class="form-group">
                    <label for="contact-number">Telephone:</label>
                    <input type="tel" id="contact-number" name="contact_number" value="{{ old('contact_number') }}" autocomplete="tel" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email-address">Email:</label>
                    <input type="email" id="email-address" name="email_address" value="{{ old('email_address') }}" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label for="preferred-contact">Preferred Form of Contact:</label>
                    <select id="preferred-contact" name="preferred_contact" required>
                        <option value="email" @selected(old('preferred_contact') === 'email')>Email</option>
                        <option value="phone" @selected(old('preferred_contact') === 'phone')>Telephone</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="message">Notes / Messages:</label>
                <textarea id="message" name="message" rows="3">{{ old('message') }}</textarea>
            </div>

            <button type="submit">Submit</button>
        </form>
    </main>
@endsection
