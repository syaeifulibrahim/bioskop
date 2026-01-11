<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\Admin\FilmController as AdminFilmController;
use App\Http\Controllers\Staff\PaymentController as StaffPaymentController;

/*
|--------------------------------------------------------------------------
| PUBLIC (GUEST & USER)
|--------------------------------------------------------------------------
*/
Route::get('/', [FilmController::class, 'index'])
    ->name('films.index');

/*
|--------------------------------------------------------------------------
| AUTH USER
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Booking & Payment User
    Route::post('/booking', [BookingController::class, 'store'])
        ->name('booking.store');

    Route::get('/payment/{booking}', [PaymentController::class, 'create'])
        ->name('payment.create');

    Route::post('/payment', [PaymentController::class, 'store'])
        ->name('payment.store');

    Route::get('/booking/history', [BookingController::class, 'history'])
        ->name('booking.history');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD (ADMIN & STAFF SATU)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,staff'])
    ->prefix('dashboard')
    ->group(function () {

        Route::get('/', fn () => view('dashboard.index'))
            ->name('dashboard');

        /*
        | ADMIN ONLY
        */
        Route::middleware('role:admin')->group(function () {
            Route::resource('films', AdminFilmController::class);
        });

        /*
        | STAFF ONLY - PAYMENT VERIFICATION
        */
        Route::middleware('role:staff')->group(function () {
            Route::get('/payments', [StaffPaymentController::class, 'index'])
                ->name('payments.index');

            Route::post('/payments/{payment}/approve', [StaffPaymentController::class, 'approve'])
                ->name('payments.approve');

            Route::post('/payments/{payment}/reject', [StaffPaymentController::class, 'reject'])
                ->name('payments.reject');
        });
    });

require __DIR__.'/auth.php';
