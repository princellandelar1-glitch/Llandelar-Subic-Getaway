@extends('admin.layout')

@section('title', 'Add Room')

@section('content')
    <h2>Add Room</h2>

    <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="field">
            <label for="hotel_id">Hotel</label>
            <select id="hotel_id" name="hotel_id" required>
                <option value="">-- Select Hotel --</option>
                @foreach($hotels as $hotel)
                    <option value="{{ $hotel->id }}" @selected(old('hotel_id') == $hotel->id)>{{ $hotel->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="name">Room Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="field">
            <label for="price">Price</label>
            <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price') }}" required>
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
        </div>

        <div class="field">
            <label for="image">Room Image (optional — uses placeholder if omitted)</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn">Save Room</button>
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
