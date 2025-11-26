<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingRequestController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LandingServiceController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TimeController;

Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/service', [LandingServiceController::class, 'index'])->name('landing.service');
Route::get('/service-detail/{slug}', [LandingServiceController::class, 'detail'])->name('landing.service.detail');
Route::post('/service-booking', [LandingServiceController::class, 'store'])->name('landing.service.booking');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/authenticate', [AuthController::class, 'authenticate'])->name('authenticate');

Route::middleware('auth')->group(function () {
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');
        Route::get('/toast', [DashboardController::class, 'toast'])->name('toast');

        Route::prefix('calendar')->name('calendar.')->group(function () {
            Route::get('/', [CalendarController::class, 'index'])->name('index');
        });

        Route::prefix('booking')->name('booking.')->group(function () {
            Route::get('/', [BookingController::class, 'index'])->name('index');
            Route::get('/list', [BookingController::class, 'list'])->name('list');
            Route::post('/not-set', [BookingController::class, 'notSet'])->name('not-set');
            Route::post('/editing', [BookingController::class, 'editing'])->name('editing');
            Route::post('/finish', [BookingController::class, 'finish'])->name('finish');
            Route::post('/process-update', [BookingController::class, 'processUpdate'])->name('process-update');
            Route::post('/insert-link', [BookingController::class, 'insertLink'])->name('insert-link');
        });

        Route::prefix('booking-request')->name('booking-request.')->group(function () {
            Route::get('/', [BookingRequestController::class, 'index'])->name('index');
            Route::get('/list', [BookingRequestController::class, 'list'])->name('list');
            Route::post('/mark-as-read', [BookingRequestController::class, 'markAsRead'])->name('markAsRead');
            Route::post('/add', [BookingRequestController::class, 'add'])->name('add');
            Route::post('/store', [BookingRequestController::class, 'store'])->name('store');
            Route::post('/edit', [BookingRequestController::class, 'edit'])->name('edit');
            Route::post('/destroy', [BookingRequestController::class, 'destroy'])->name('destroy');
            Route::post('/approve-store', [BookingRequestController::class, 'approve_store'])->name('approve_store');
            Route::post('/decline', [BookingRequestController::class, 'decline'])->name('decline');
            Route::get('/indicator', [BookingRequestController::class, 'indicator'])->name('indicator');
            Route::get('/whatsapp/{id}', [BookingRequestController::class, 'whatsapp'])->name('whatsapp');
        });

        Route::prefix('category')->name('category.')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])->name('index');
            Route::get('/list', [CategoryController::class, 'list'])->name('list');
            Route::post('/add', [CategoryController::class, 'add'])->name('add');
            Route::post('/store', [CategoryController::class, 'store'])->name('store');
            Route::post('/destroy', [CategoryController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('service')->name('service.')->group(function () {
            Route::get('/', [ServiceController::class, 'index'])->name('index');
            Route::get('/list', [ServiceController::class, 'list'])->name('list');
            Route::post('/add', [ServiceController::class, 'add'])->name('add');
            Route::post('/store', [ServiceController::class, 'store'])->name('store');
            Route::post('/destroy', [ServiceController::class, 'destroy'])->name('destroy');
            Route::post('/destroy_features', [ServiceController::class, 'destroy_features'])->name('destroy_features');
        });

        Route::prefix('time')->name('time.')->group(function () {
            Route::get('/', [TimeController::class, 'index'])->name('index');
            Route::get('/list', [TimeController::class, 'list'])->name('list');
            Route::post('/add', [TimeController::class, 'add'])->name('add');
            Route::post('/store', [TimeController::class, 'store'])->name('store');
            Route::post('/destroy', [TimeController::class, 'destroy'])->name('destroy');
        });
    });

    Route::get('/dashboard/notification-content', [\App\Http\Controllers\NotificationController::class, 'bookingContent'])->name('dashboard.notification.content');
    Route::get('/dashboard/notification-toast', [\App\Http\Controllers\NotificationController::class, 'bookingToast'])->name('dashboard.notification.toast');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
