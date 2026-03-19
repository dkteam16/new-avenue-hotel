<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\RoomImageController;

/* =====================================================
   PUBLIC ROUTES
====================================================== */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');

/* =====================================================
   AUTH ROUTES (GUEST)
====================================================== */
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/* =====================================================
   BOOKING ROUTES (AUTH REQUIRED)
====================================================== */
Route::middleware('auth')->group(function () {
    // Booking create & store
    Route::get('/book/{room}',  [BookingController::class, 'create'])->name('booking.create');
    Route::post('/book',        [BookingController::class, 'store'])->name('booking.store');

    // My bookings
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('my.bookings');
  
    // Cancel booking
    Route::delete('/booking/{id}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');

    // Pay now (for pending bookings)
    Route::get('/booking/{booking}/pay', [BookingController::class, 'payWithStripe'])->name('payment.pay');
});

/* =====================================================
   STRIPE PAYMENT CALLBACKS (NO AUTH — Stripe redirects here)
====================================================== */
Route::get('/payment/success/{booking}', [BookingController::class, 'success'])->name('payment.success');
Route::get('/payment/cancel/{booking}',  [BookingController::class, 'cancelPayment'])->name('payment.cancel');

/* =====================================================
   ADMIN AUTH ROUTES
====================================================== */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login',  [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    });

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    /* ===================================================
       ADMIN PROTECTED ROUTES
    ==================================================== */
    Route::middleware('admin')->group(function () {
        // Dashboard
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // Rooms CRUD
        Route::get('/rooms',             [AdminController::class, 'roomsIndex'])->name('rooms.index');
        Route::get('/rooms/create',      [AdminController::class, 'roomsCreate'])->name('rooms.create');
        Route::post('/rooms',            [AdminController::class, 'roomsStore'])->name('rooms.store');
        Route::get('/rooms/{room}/edit', [AdminController::class, 'roomsEdit'])->name('rooms.edit');
        Route::put('/rooms/{room}',      [AdminController::class, 'roomsUpdate'])->name('rooms.update');
        Route::delete('/rooms/{room}',   [AdminController::class, 'roomsDestroy'])->name('rooms.destroy');

          Route::post('rooms/{room}/images',                     [RoomImageController::class, 'store'])        ->name('rooms.images.store');
            Route::patch('rooms/{room}/images/{image}/set-cover',  [RoomImageController::class, 'setCover'])     ->name('rooms.images.set-cover');
            Route::patch('rooms/{room}/images/{image}/caption',    [RoomImageController::class, 'updateCaption'])->name('rooms.images.caption');
            Route::delete('rooms/{room}/images/{image}',           [RoomImageController::class, 'destroy'])      ->name('rooms.images.destroy');
            Route::post('rooms/{room}/images/reorder',             [RoomImageController::class, 'reorder'])      ->name('rooms.images.reorder');



        // Bookings
        Route::get('/bookings',                    [AdminController::class, 'bookingsIndex'])->name('bookings.index');
        Route::get('/bookings/{booking}',          [AdminController::class, 'bookingsShow'])->name('bookings.show');
        Route::patch('/bookings/{booking}/confirm', [AdminController::class, 'bookingsConfirm'])->name('bookings.confirm');

        // Users
        Route::get('/users', [AdminController::class, 'users'])->name('users');
    });
});


Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

    // Hero Slides — full CRUD
    Route::resource('hero-slides', HeroSlideController::class);

    // Toggle active/inactive
    Route::patch('hero-slides/{heroSlide}/toggle', [HeroSlideController::class, 'toggle'])
         ->name('hero-slides.toggle');

    // AJAX drag-to-reorder
    Route::post('hero-slides/reorder', [HeroSlideController::class, 'reorder'])
         ->name('hero-slides.reorder');

});