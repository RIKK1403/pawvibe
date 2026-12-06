<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/chat', [PageController::class, 'chat'])->name('chat');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
