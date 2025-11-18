<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/home', [HomeController::class, 'index'])->middleware(['auth'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/quotes', [QuoteController::class, 'store'])->name('quotes.store');

    Route::get('/invoice/{id}', [InvoiceController::class, 'show'])->name('invoice.show');

    Route::get('/payment/{id}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{id}', [PaymentController::class, 'store'])->name('payment.store');
    Route::get('/payment/{id}/confirmation', [PaymentController::class, 'confirmation'])->name('payment.confirmation');

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');

    Route::get('/receipts/{id}', [ReceiptController::class, 'show'])->name('receipts.show');
});

require __DIR__.'/auth.php';

Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/admin/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
Route::post('/admin/bookings/{id}/approve', [App\Http\Controllers\Admin\BookingController::class, 'approve'])->name('admin.bookings.approve');
Route::post('/admin/bookings/{id}/reject', [App\Http\Controllers\Admin\BookingController::class, 'reject'])->name('admin.bookings.reject');
Route::delete('/admin/bookings/{id}', [App\Http\Controllers\Admin\BookingController::class, 'destroy'])->name('admin.bookings.destroy');

Route::resource('/admin/clients', App\Http\Controllers\Admin\ClientController::class, [
    'as' => 'admin'
])->except(['show']);
Route::resource('/admin/packages', App\Http\Controllers\Admin\PackageController::class, [
    'as' => 'admin'
])->except(['show']);
Route::get('/admin/calendar', function () { return view('admin.calendar.index'); })->name('admin.calendar.index');
Route::get('/admin/settings', function () { return view('admin.settings.index'); })->name('admin.settings.index');
