@extends('admin.layout')

@section('title', 'Edit Hotel')

@section('content')
    <h2>Edit Hotel</h2>

    <form action="{{ route('admin.hotels.update', $hotel) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="name">Hotel Name / Title</label>
            <input type="text" id="name" name="name" value="{{ old('name', $hotel->name) }}" required>
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" required>{{ old('description', $hotel->description) }}</textarea>
        </div>

        <div class="field">
            <label>Current Image</label>
            <img src="{{ $hotel->image_url }}" alt="{{ $hotel->name }}" class="thumb">
        </div>

        <div class="field">
            <label for="image">Replace Image (optional)</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn">Update Hotel</button>
        <a href="{{ route('admin.hotels.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
