<div class="booking-form">
    <h3>Request Booking</h3>

    <form action="{{ route('bookings.store') }}" method="post">
        @csrf

        @guest
            @include('partials.booking-login-prompt')
        @else
            @include('partials.booking-hotel-select')

            <label for="book-name">Your Name</label>
            <input type="text" id="book-name" name="full_name" value="{{ old('full_name', auth()->user()->name) }}" placeholder="Juan Dela Cruz" autocomplete="name" required>

            <label for="book-dest">Your Destination</label>
            <select id="book-dest" name="destination" required>
                <option value="">Select Destination</option>
                <option value="Subic Bay" @selected(old('destination') === 'Subic Bay')>Subic Bay</option>
                <option value="Cubcub Falls" @selected(old('destination') === 'Cubcub Falls')>Cubcub Falls</option>
                <option value="Tree Top Adventure" @selected(old('destination') === 'Tree Top Adventure')>Tree Top Adventure</option>
            </select>

            <label for="book-arrival">Date of Arrival</label>
            <input type="date" id="book-arrival" name="arrival_date" value="{{ old('arrival_date') }}" required>

            <label for="book-departure">Date of Departure</label>
            <input type="date" id="book-departure" name="departure_date" value="{{ old('departure_date') }}" required>

            <label>No. of Persons</label>
            <div class="persons-row">
                <div class="persons-field">
                    <label for="book-adults">Adults</label>
                    <input type="number" id="book-adults" name="adults" value="{{ old('adults', 1) }}" placeholder="0" min="1" required>
                </div>
                <div class="persons-field">
                    <label for="book-children">Children</label>
                    <input type="number" id="book-children" name="children" value="{{ old('children', 0) }}" placeholder="0" min="0">
                </div>
            </div>

            <label for="book-contact">Contact Number</label>
            <input type="tel" id="book-contact" name="phone_number" value="{{ old('phone_number') }}" placeholder="(+63) 9XX XXX XXXX" autocomplete="tel" required>

            <label for="book-email">Email Address</label>
            <input type="email" id="book-email" name="email_address" value="{{ old('email_address', auth()->user()->email) }}" placeholder="you@email.com" autocomplete="email" required>

            <label for="book-pref">Preferred Contact</label>
            <select id="book-pref" name="preferred_contact" required>
                <option value="email" @selected(old('preferred_contact') === 'email')>Email</option>
                <option value="phone" @selected(old('preferred_contact') === 'phone')>Telephone</option>
            </select>

            <button type="submit">Submit</button>
        @endguest
    </form>
</div>

<div class="ad-portrait"><p>ad</p></div>
<div class="ad-portrait"><p>ad</p></div>
<div class="ad-portrait"><p>ad</p></div>
