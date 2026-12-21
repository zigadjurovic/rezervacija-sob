<?php

use App\Http\Controllers\GuestController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/reservations');

Route::resource('rooms', RoomController::class);
Route::resource('guests', GuestController::class);
Route::resource('reservations', ReservationController::class);
