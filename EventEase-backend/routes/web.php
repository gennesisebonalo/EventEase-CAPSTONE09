<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\AttendeeController;
use App\Http\Controllers\AnalyticsController;

Route::get('/analytics', [AnalyticsController::class, 'showAnalytics']);

Route::post('/admin/events', [EventController::class, 'store'])->name('admin.events.store');
Route::resource('events', EventController::class);


Route::get('/attendees', [AttendeeController::class, 'index']);
Route::get('/analytics', [AnalyticsController::class, 'index']);
Route::get('/analytics', [AnalyticsController::class, 'showAnalytics']);  
Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
Route::get('/attendees', [AttendeeController::class, 'index'])->name('attendees.index');



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('admin/events', EventController::class);
    Route::get('/notifications', [DashboardController::class, 'notifications'])->name('notifications');
    Route::get('/calendar', [DashboardController::class, 'calendar'])->name('calendar');
    // You can add more admin routes here
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
