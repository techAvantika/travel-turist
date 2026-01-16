<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Ajax;
use App\Http\Controllers\ImportExportCsv;

// Home Route
Route::get('/', [HomeController::class, 'meetandgreet']);
Route::match(['get', 'post'], '/', [HomeController::class, 'meetandgreet']);
Route::get('/meetandgreet', [HomeController::class, 'meetandgreet']);
Route::get('/search-result', [HomeController::class, 'mng_result'])->name('search-result');
Route::post('/search-result', [HomeController::class, 'mng_result'])->name('search-result');

// Static Pages
Route::get('/services', function () {
    return view('services');
});

Route::get('/contact', function () {
    return view('contact');
});

// Booking Routes
Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/airport-search', [Ajax::class, 'search']);
//Data stored in db table
Route::get('/serviceInclusionToModel',[ImportExportCsv::class,'importServiceInclusionToModel']);
