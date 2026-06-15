<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpecialtyController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\AppointmentController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware(['admin'])->group(function () {
    Route::resource('specialties', SpecialtyController::class);
    Route::resource('doctors', DoctorController::class);
    Route::resource('rooms', RoomController::class);
});

Route::get('/booking', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/booking', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/booking/summary/{id}', [AppointmentController::class, 'summary'])->name('appointments.summary');