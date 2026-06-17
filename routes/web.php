<?php

use App\Http\Controllers\HotelController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminHotelController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HotelController::class, 'index'])->name('home');
Route::get('/hotels', [HotelController::class, 'index'])->name('hotels.index');
Route::get('/hotels/{id}', [HotelController::class, 'show'])->name('hotels.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
});

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create/{roomId}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings/{roomId}', [BookingController::class, 'store'])->name('bookings.store');
    Route::delete('/bookings/{id}', [BookingController::class, 'cancel'])->name('bookings.cancel');
    
    Route::post('/reviews/{hotelId}', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::prefix('staff')->group(function () {
        Route::get('/hotels', [\App\Http\Controllers\StaffHotelController::class, 'index'])->name('staff.hotels.index');
        Route::get('/hotels/{id}', [\App\Http\Controllers\StaffHotelController::class, 'show'])->name('staff.hotels.show');

        Route::get('/hotels/{id}/edit', [\App\Http\Controllers\StaffHotelManagementController::class, 'showEdit'])->name('staff.hotels.edit');
        Route::put('/hotels/{id}', [\App\Http\Controllers\StaffHotelManagementController::class, 'update'])->name('staff.hotels.update');
        Route::post('/hotels/{hotelId}/rooms', [\App\Http\Controllers\StaffHotelManagementController::class, 'storeRoom'])->name('staff.rooms.store');
    });
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::prefix('reviews')->name('reviews.')->group(function () {
        Route::get('/', [ReviewController::class, 'adminIndex'])
            ->can('view', Review::class)
            ->name('index');

        Route::prefix('{review}')->group(function () {
            Route::put('/', [ReviewController::class, 'approve'])
                ->can('approve', 'review')
                ->name('approve');

            Route::delete('/', [ReviewController::class, 'reject'])
                ->can('reject', 'review')
                ->name('reject');
        });
    });

    Route::prefix('hotels')->name('hotels.')->group(function () {
        Route::get('create', [AdminHotelController::class, 'create'])
            ->name('create');
        
        Route::put('/', [AdminHotelController::class, 'store'])
            ->name('store');

        Route::delete('{hotel}', [AdminHotelsDeleteController::class, 'destroy'])
            ->name('destroy');
    });
});
