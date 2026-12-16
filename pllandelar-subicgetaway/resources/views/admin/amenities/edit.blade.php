@extends('admin.layout')

@section('title', 'Edit Feature / Amenity')

@section('content')
    <h2>Edit Feature / Amenity</h2>

    <form action="{{ route('admin.amenities.update', $amenity) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="hotel_id">Hotel</label>
            <select id="hotel_id" name="hotel_id" required>
                @foreach($hotels as $hotel)
                    <option value="{{ $hotel->id }}" @selected(old('hotel_id', $amenity->hotel_id) == $hotel->id)>{{ $hotel->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="title">Title / Name</label>
            <input type="text" id="title" name="title" value="{{ old('title', $amenity->title) }}" required>
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3" required>{{ old('description', $amenity->description) }}</textarea>
        </div>

        <div class="field">
            <label>Image Preview</label>
            @if($amenity->image)
                <img src="{{ $amenity->image_url }}" alt="{{ $amenity->title }}" class="thumb">
            @else
                <p class="no-image">No image uploaded for this item.</p>
            @endif
        </div>

        <div class="field">
            <label for="image">Replace Image (optional)</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn">Update Amenity</button>
        <a href="{{ route('admin.amenities.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
