@extends('admin.layout')

@section('title', 'Manage Features & Amenities')

@section('content')
    <div class="page-header">
        <h2>Features &amp; Amenities</h2>
        <a href="{{ route('admin.amenities.create') }}" class="btn">+ Add Feature / Amenity</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Hotel</th>
                <th>Title / Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($amenities as $amenity)
                <tr>
                    <td>
                        @if($amenity->image)
                            <img src="{{ $amenity->image_url }}" alt="{{ $amenity->title }}" class="thumb">
                        @else
                            <span class="no-image">&mdash;</span>
                        @endif
                    </td>
                    <td>{{ $amenity->hotel->name }}</td>
                    <td><strong>{{ $amenity->title }}</strong></td>
                    <td>{{ $amenity->description }}</td>
                    <td>
                        <a href="{{ route('admin.amenities.edit', $amenity) }}" class="btn btn-secondary">Edit</a>
                        <form action="{{ route('admin.amenities.destroy', $amenity) }}" method="POST" class="inline-form" onsubmit="return confirm('Delete this item?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No features or amenities added yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
