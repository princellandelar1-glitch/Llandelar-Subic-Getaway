@extends('admin.layout')

@section('title', 'Manage Rooms')

@section('content')
    <div class="page-header">
        <h2>Rooms</h2>
        <a href="{{ route('admin.rooms.create') }}" class="btn">+ Add Room</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Hotel</th>
                <th>Room Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rooms as $room)
                <tr>
                    <td><img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="thumb"></td>
                    <td>{{ $room->hotel->name }}</td>
                    <td><strong>{{ $room->name }}</strong></td>
                    <td>{{ number_format((float) $room->price, 2) }}</td>
                    <td>{{ $room->description }}</td>
                    <td>
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-secondary">Edit</a>
                        <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" class="inline-form" onsubmit="return confirm('Delete this room?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No rooms added yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
