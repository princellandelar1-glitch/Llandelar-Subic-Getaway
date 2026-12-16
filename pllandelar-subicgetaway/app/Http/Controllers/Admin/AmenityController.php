<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Models\Hotel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AmenityController extends Controller
{
    public function index(): View
    {
        $amenities = Amenity::with('hotel')->latest()->get();

        return view('admin.amenities.index', compact('amenities'));
    }

    public function create(): View
    {
        $hotels = Hotel::orderBy('name')->get();

        return view('admin.amenities.create', compact('hotels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hotel_id' => ['required', 'exists:hotels,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('amenities', 'public');
        }

        Amenity::create($data);

        return redirect()->route('admin.amenities.index')->with('success', 'Feature/amenity added.');
    }

    public function edit(Amenity $amenity): View
    {
        $hotels = Hotel::orderBy('name')->get();

        return view('admin.amenities.edit', compact('amenity', 'hotels'));
    }

    public function update(Request $request, Amenity $amenity): RedirectResponse
    {
        $data = $request->validate([
            'hotel_id' => ['required', 'exists:hotels,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($amenity->image) {
                Storage::disk('public')->delete($amenity->image);
            }

            $data['image'] = $request->file('image')->store('amenities', 'public');
        }

        $amenity->update($data);

        return redirect()->route('admin.amenities.index')->with('success', 'Feature/amenity updated.');
    }

    public function destroy(Amenity $amenity): RedirectResponse
    {
        if ($amenity->image) {
            Storage::disk('public')->delete($amenity->image);
        }

        $amenity->delete();

        return redirect()->route('admin.amenities.index')->with('success', 'Feature/amenity deleted.');
    }
}
