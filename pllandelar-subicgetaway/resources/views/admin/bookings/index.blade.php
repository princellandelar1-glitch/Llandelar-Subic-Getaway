@extends('admin.layout')

@section('title', 'Bookings & Messages')

@section('content')
    <h2>All Bookings</h2>
    <table>
        <thead>
            <tr>
                <th>Guest</th>
                <th>Email</th>
                <th>Hotel</th>
                <th>Room</th>
                <th>Check-In</th>
                <th>Check-Out</th>
                <th>Guests</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td>{{ $booking->guest_name }}</td>
                    <td>{{ $booking->guest_email }}</td>
                    <td>{{ $booking->hotel->name ?? 'N/A' }}</td>
                    <td>{{ $booking->room->name ?? 'Any / Not specified' }}</td>
                    <td>{{ $booking->check_in }}</td>
                    <td>{{ $booking->check_out }}</td>
                    <td>{{ $booking->guests }}</td>
                    <td>{{ $booking->notes }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No bookings recorded yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2 class="section-gap">Contact Messages</h2>
    <table>
        <thead>
            <tr>
                <th>From</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Received</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $msg)
                <tr>
                    <td>{{ $msg->name }}</td>
                    <td>{{ $msg->email }}</td>
                    <td>{{ $msg->subject }}</td>
                    <td>{{ $msg->message }}</td>
                    <td>{{ $msg->created_at?->diffForHumans() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No messages received yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
