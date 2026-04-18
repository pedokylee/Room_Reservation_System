<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    Route::resource('rooms', RoomController::class);
    Route::delete('/room-images/{image}', [RoomController::class, 'deleteImage'])->name('room-images.destroy');
    Route::put('/room-images/{image}/primary', [RoomController::class, 'setPrimaryImage'])->name('room-images.primary');
    
    Route::resource('reservations', ReservationController::class);
    Route::put('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.status');
    Route::get('/reservations/{reservation}/pdf', [ReservationController::class, 'downloadPdf'])->name('reservations.pdf');
    Route::get('/reservations/checkin/{code}', [ReservationController::class, 'checkin'])->name('reservations.checkin');
    Route::post('/reservations/check-availability', [ReservationController::class, 'checkAvailability'])->name('reservations.check-availability');
    
    Route::middleware('admin')->prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::post('/usage', [ReportController::class, 'usage'])->name('usage');
        Route::post('/export-pdf', [ReportController::class, 'exportPdf'])->name('export-pdf');
    });
});

Route::get('/', function () {
    return redirect('/dashboard');
});