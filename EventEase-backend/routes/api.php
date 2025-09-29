<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\EventController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::put('/profile', [AuthController::class, 'updateProfile']);

// Public events listing for mobile app
Route::get('/events', [EventController::class, 'apiIndex']);

// Notifications API
Route::get('/notifications', function() {
    $notifications = \App\Models\Notification::with(['event', 'user'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function($n) {
            return [
                'id' => $n->id,
                'title' => $n->title,
                'message' => $n->message,
                'is_read' => $n->is_read,
                'created_at' => $n->created_at,
                'event' => [
                    'id' => $n->event->id,
                    'title' => $n->event->title,
                    'start_time' => $n->event->start_time,
                ]
            ];
        });
    
    return response()->json(['data' => $notifications]);
});
