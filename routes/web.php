<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TourController;
use App\Http\Controllers\BookingController;

Route::get('/', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/create', [TourController::class, 'create'])->name('tours.create');
Route::post('/tours', [TourController::class, 'store'])->name('tours.store');

Route::get('/bookings/{tour_id}', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/admin/bookings', [BookingController::class, 'index'])->name('bookings.index');

Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');
