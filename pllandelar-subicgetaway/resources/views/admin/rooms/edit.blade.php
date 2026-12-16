@extends('admin.layout')

@section('title', 'Edit Room')

@section('content')
    <h2>Edit Room</h2>

    <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="hotel_id">Hotel</label>
            <select id="hotel_id" name="hotel_id" required>
                @foreach($hotels as $hotel)
                    <option value="{{ $hotel->id }}" @selected(old('hotel_id', $room->hotel_id) == $hotel->id)>{{ $hotel->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="name">Room Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $room->name) }}" required>
        </div>

        <div class="field">
            <label for="price">Price</label>
            <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $room->price) }}" required>
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3" required>{{ old('description', $room->description) }}</textarea>
        </div>

        <div class="field">
            <label>Current Image</label>
            <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="thumb">
        </div>

        <div class="field">
            <label for="image">Replace Image (optional)</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn">Update Room</button>
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
