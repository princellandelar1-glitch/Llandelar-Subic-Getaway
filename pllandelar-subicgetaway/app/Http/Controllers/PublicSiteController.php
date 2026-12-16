<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Message;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    private function bookingHotels(): Collection
    {
        return Hotel::query()->orderBy('name')->get(['id', 'name']);
    }

    public function index(): View
    {
        return view('pages.home', ['bookingHotels' => $this->bookingHotels()]);
    }

    public function about(): View
    {
        return view('pages.about', ['bookingHotels' => $this->bookingHotels()]);
    }

    public function hotels(): View
    {
        $hotels = Hotel::withCount(['amenities', 'rooms'])->latest()->get();

        return view('pages.hotels', [
            'hotels' => $hotels,
            'bookingHotels' => $this->bookingHotels(),
        ]);
    }

    public function showHotel(Hotel $hotel): View
    {
        $hotel->load(['amenities', 'rooms']);

        return view('pages.hotel-show', [
            'hotel' => $hotel,
            'bookingHotels' => $this->bookingHotels(),
        ]);
    }

    public function attractions(): View
    {
        return view('pages.attractions', ['bookingHotels' => $this->bookingHotels()]);
    }

    public function newsEvent(): View
    {
        return view('pages.news', ['bookingHotels' => $this->bookingHotels()]);
    }

    public function contact(): View
    {
        return view('pages.contact', ['bookingHotels' => $this->bookingHotels()]);
    }

    public function createBooking(): View
    {
        return view('pages.home', ['bookingHotels' => $this->bookingHotels()]);
    }

    public function storeBooking(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'full_name' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'arrival_date' => 'required|date',
            'departure_date' => 'required|date|after_or_equal:arrival_date',
            'adults' => 'required|integer|min:1',
            'children' => 'nullable|integer|min:0',
            'phone_number' => 'required|string|max:50',
            'email_address' => 'required|email|max:255',
            'preferred_contact' => 'required|in:email,phone',
        ]);

        Booking::create([
            'hotel_id' => $validated['hotel_id'],
            'guest_name' => $validated['full_name'],
            'guest_email' => $validated['email_address'],
            'check_in' => $validated['arrival_date'],
            'check_out' => $validated['departure_date'],
            'guests' => $validated['adults'] + ($validated['children'] ?? 0),
            'notes' => implode("\n", [
                'Destination: '.$validated['destination'],
                'Contact number: '.$validated['phone_number'],
                'Preferred contact: '.$validated['preferred_contact'],
            ]),
        ]);

        return back()->with('success', 'Your booking request has been submitted!');
    }

    public function storeMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'arrival_date' => 'required|date',
            'departure_date' => 'required|date|after_or_equal:arrival_date',
            'adults_count' => 'required|integer|min:1',
            'children_count' => 'nullable|integer|min:0',
            'activities' => 'required|array|min:1',
            'activities.*' => 'in:swimming,surfing,kayaking,diving',
            'others' => 'nullable|string|max:255',
            'contact_number' => 'required|string|max:50',
            'email_address' => 'required|email|max:255',
            'preferred_contact' => 'required|in:email,phone',
            'message' => 'nullable|string|max:5000',
        ]);

        $messageLines = [
            'Location: '.$validated['location'],
            'Destination: '.$validated['destination'],
            'Arrival: '.$validated['arrival_date'],
            'Return: '.$validated['departure_date'],
            'Adults: '.$validated['adults_count'],
            'Children: '.($validated['children_count'] ?? 0),
            'Activities: '.implode(', ', $validated['activities']),
            'Other: '.($validated['others'] ?? 'None'),
            'Telephone: '.$validated['contact_number'],
            'Preferred contact: '.$validated['preferred_contact'],
        ];

        if (! empty($validated['message'])) {
            $messageLines[] = 'Additional notes: '.$validated['message'];
        }

        Message::create([
            'name' => $validated['full_name'],
            'email' => $validated['email_address'],
            'subject' => 'Subic Bay travel inquiry',
            'message' => implode("\n", $messageLines),
        ]);

        return back()->with('success', 'Thank you! Your message has been sent.');
    }
}
