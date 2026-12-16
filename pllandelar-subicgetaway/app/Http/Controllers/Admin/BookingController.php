<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Message;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with(['hotel', 'room'])->latest()->get();
        $messages = Message::latest()->get();

        return view('admin.bookings.index', compact('bookings', 'messages'));
    }
}
