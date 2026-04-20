<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/reservations/checkin/{code}', [ReservationController::class, 'checkin'])
    ->name('reservations.checkin');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::match(['put', 'patch'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('rooms', RoomController::class)->only(['index', 'show']);

    Route::middleware('admin')->group(function () {
        Route::resource('rooms', RoomController::class)->except(['index', 'show']);
        Route::delete('/room-images/{image}', [RoomController::class, 'deleteImage'])->name('room-images.destroy');
        Route::put('/room-images/{image}/primary', [RoomController::class, 'setPrimaryImage'])->name('room-images.primary');
        Route::put('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.status');

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::post('/usage', [ReportController::class, 'usage'])->name('usage');
            Route::post('/export-pdf', [ReportController::class, 'exportPdf'])->name('export-pdf');
        });
    });

    Route::resource('reservations', ReservationController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::get('/reservations/{reservation}/pdf', [ReservationController::class, 'downloadPdf'])->name('reservations.pdf');
    Route::post('/reservations/check-availability', [ReservationController::class, 'checkAvailability'])->name('reservations.check-availability');
});

require __DIR__.'/auth.php';
