@extends('admin.layout')

@section('title', 'Manage Hotels')

@section('content')
    <div class="page-header">
        <h2>Hotels</h2>
        <a href="{{ route('admin.hotels.create') }}" class="btn">+ Add Hotel</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Description</th>
                <th>Amenities</th>
                <th>Rooms</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hotels as $hotel)
                <tr>
                    <td><img src="{{ $hotel->image_url }}" alt="{{ $hotel->name }}" class="thumb"></td>
                    <td><strong>{{ $hotel->name }}</strong></td>
                    <td>{{ \Illuminate\Support\Str::limit($hotel->description, 100) }}</td>
                    <td>{{ $hotel->amenities_count }}</td>
                    <td>{{ $hotel->rooms_count }}</td>
                    <td>
                        <a href="{{ route('admin.hotels.edit', $hotel) }}" class="btn btn-secondary">Edit</a>
                        <form action="{{ route('admin.hotels.destroy', $hotel) }}" method="POST" class="inline-form" onsubmit="return confirm('Delete this hotel?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hotels added yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
