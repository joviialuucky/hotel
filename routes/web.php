<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;

use App\Http\Controllers\GuestController;

Route::resource('guests', GuestController::class);
Route::resource('rooms', RoomController::class);



Route::get('/', function () {
    return view('welcome');
});
