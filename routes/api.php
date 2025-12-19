<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('/events', [EventController::class, 'index']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/events', [EventController::class, 'store']);
    Route::post('/events/{id}/purchase', [TicketController::class, 'purchase']);

    Route::get('/admin/fraud-logs', [AdminController::class, 'indexFraudLogs']);
    Route::post('/admin/blacklist', [AdminController::class, 'blacklistIp']);
    Route::delete('/admin/blacklist/{ip}', [AdminController::class, 'unblacklistIp']);
});
