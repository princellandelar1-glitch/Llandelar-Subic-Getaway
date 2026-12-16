@extends('admin.layout')

@section('title', 'Add Feature / Amenity')

@section('content')
    <h2>Add Feature / Amenity</h2>

    <form action="{{ route('admin.amenities.store') }}" method="POST" enctype="multipart/form-data">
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
            <label for="title">Title / Name</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
        </div>

        <div class="field">
            <label for="image">Optional Image</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn">Save Amenity</button>
        <a href="{{ route('admin.amenities.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
