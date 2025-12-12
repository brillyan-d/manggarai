<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\User\PageController;
use App\Http\Controllers\User\BookingController as UserBookingController;

// Public
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/rooms', [PageController::class, 'rooms'])->name('rooms.index');
Route::get('/rooms/{room}', [PageController::class, 'show'])->name('rooms.show');

// Auth
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.bookings');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User Bookings
    Route::get('/my-bookings', [UserBookingController::class, 'index'])->name('user.bookings');
    Route::post('/rooms/{room}/book', [UserBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}/pay', [UserBookingController::class, 'payment'])->name('bookings.pay');
    Route::post('/bookings/{booking}/pay', [UserBookingController::class, 'processPayment'])->name('bookings.process-payment');
});

// Admin
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('rooms', RoomController::class);
    Route::resource('room-types', RoomTypeController::class);
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
});

require __DIR__.'/auth.php';
