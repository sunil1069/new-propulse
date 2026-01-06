<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\AvailabilityController;
use App\Http\Controllers\Api\HotelController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\BlockController;
use App\Http\Controllers\Api\FavoriteController;


Route::get('listings/{listing}/availability', [AvailabilityController::class, 'index']);

//Route::get('listings/{listing}/calendar', [AvailabilityController::class, 'calendar']);
Route::post('bookings/quote', [BookingController::class, 'quote']);

//Route::post('bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('bookings', [BookingController::class, 'index']);
Route::get('bookings/{booking}', [BookingController::class, 'show']);
Route::any('bookings/{booking}/accept', [BookingController::class, 'accept']);
Route::post('bookings/{booking}/decline', [BookingController::class, 'decline']);

Route::post('bookings/{booking}/pay-balance', [BookingController::class, 'payBalance']);
Route::get('bookings/{id}/status', [BookingController::class, 'getStatus']);

Route::post('availability/blocks', [BlockController::class, 'store']);
Route::delete('availability/blocks/{block}', [BlockController::class, 'destroy']);

//Route::post('/api/booking/extend-payment', [BookingController::class, 'extensionConfirm']);






?>