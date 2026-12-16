@extends('admin.layout')

@section('title', 'Add Hotel')

@section('content')
    <h2>Add Hotel</h2>

    <form action="{{ route('admin.hotels.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="field">
            <label for="name">Hotel Name / Title</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
        </div>

        <div class="field">
            <label for="image">Hotel Image (optional — uses placeholder if omitted)</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn">Save Hotel</button>
        <a href="{{ route('admin.hotels.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
