<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RoomController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/booking', [BookingController::class, 'bookingView'])->name('bookingView');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking-list', [BookingController::class, 'bookingListView'])->name('bookingListView');
    Route::post('/booking/{id}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
    
    Route::get('/customer', [CustomerController::class, 'customerView'])->name('customerView');
    Route::post('/customer/update', [CustomerController::class, 'update'])->name('customer.update');
    
    Route::get('/payment/{booking_id?}', [PaymentController::class, 'paymentView'])->name('paymentView');
    Route::post('/payment/process', [PaymentController::class, 'processPayment'])->name('payment.process');
    
    Route::get('/rooms', [RoomController::class, 'roomsView'])->name('roomsView');
});



require __DIR__.'/auth.php';
