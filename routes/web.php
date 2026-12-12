<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CallController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::post('/appointments', [AppointmentController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('appointments.store');

// Login & registrasi (hanya tamu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Chat, voice call, video call (user & dokter)
Route::middleware(['auth', EnsureRole::class.':user,dokter'])->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->whereNumber('conversation')->name('chat.show');
    Route::get('/chat/{conversation}/messages/{message}/image', [ChatController::class, 'image'])
        ->whereNumber(['conversation', 'message'])
        ->name('chat.image');
    Route::get('/chat/{conversation}/poll', [ChatController::class, 'poll'])->whereNumber('conversation')->name('chat.poll');
    Route::post('/chat/{conversation}/messages', [ChatController::class, 'send'])->whereNumber('conversation')->name('chat.messages');
    Route::post('/chat/{conversation}/notes', [ChatController::class, 'notes'])->whereNumber('conversation')->name('chat.notes');
    Route::post('/chat/{conversation}/calls', [CallController::class, 'start'])->whereNumber('conversation')->name('chat.calls');

    Route::post('/calls/{call}/accept', [CallController::class, 'accept'])->whereNumber('call')->name('calls.accept');
    Route::post('/calls/{call}/decline', [CallController::class, 'decline'])->whereNumber('call')->name('calls.decline');
    Route::post('/calls/{call}/end', [CallController::class, 'end'])->whereNumber('call')->name('calls.end');
    Route::post('/calls/{call}/signal', [CallController::class, 'signal'])->whereNumber('call')->name('calls.signal');
});
Route::post('/chat/start', [ChatController::class, 'start'])
    ->middleware(['auth', EnsureRole::class.':user'])
    ->name('chat.start');

// Panel admin
Route::middleware(['auth', EnsureRole::class.':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::post('/users/{user}/role', [AdminController::class, 'updateRole'])->whereNumber('user')->name('users.role');
    Route::post('/appointments/{appointment}/status', [AdminController::class, 'updateAppointmentStatus'])->whereNumber('appointment')->name('appointments.status');
});
