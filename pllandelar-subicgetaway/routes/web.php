<?php

use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\HotelController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Public site
Route::get('/', [PublicSiteController::class, 'index'])->name('home');
Route::get('/about', [PublicSiteController::class, 'about'])->name('about');
Route::get('/hotels-resto', [PublicSiteController::class, 'hotels'])->name('hotels-resto');
Route::get('/hotels/{hotel}', [PublicSiteController::class, 'showHotel'])->name('hotels.show');
Route::get('/attractions', [PublicSiteController::class, 'attractions'])->name('attractions');
Route::get('/news-event', [PublicSiteController::class, 'newsEvent'])->name('news-event');
Route::get('/contact', [PublicSiteController::class, 'contact'])->name('contact');
Route::redirect('/hotelpage', '/hotels-resto')->name('hotelpage');

// Bookings and messages
Route::get('/book', [PublicSiteController::class, 'createBooking'])->name('bookings.create');
Route::post('/book', [PublicSiteController::class, 'storeBooking'])->middleware('auth')->name('bookings.store');
Route::post('/messages', [PublicSiteController::class, 'storeMessage'])->name('messages.store');

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::redirect('/', '/admin/hotels');

    Route::resource('hotels', HotelController::class)->except(['show']);
    Route::resource('amenities', AmenityController::class)->except(['show']);
    Route::resource('rooms', RoomController::class)->except(['show']);

    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
});
