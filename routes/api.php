<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\PublicApiController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\EventApiController;
use App\Http\Controllers\Api\ScheduleApiController;
use App\Http\Controllers\Api\ParticipantApiController;

// Public Endpoints
Route::get('/landing', [PublicApiController::class, 'landingData']);
Route::get('/events/{id}', [PublicApiController::class, 'showEvent']);
Route::post('/register', [PublicApiController::class, 'register']);
Route::post('/join-activity', [PublicApiController::class, 'joinActivity']);

// Admin Auth
Route::post('/admin/login', [AuthApiController::class, 'login']);

// Protected Admin Endpoints
Route::middleware('api.admin')->prefix('admin')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/dashboard', [DashboardApiController::class, 'index']);

    Route::apiResource('events', EventApiController::class);
    Route::get('/events/{id}/participants', [EventApiController::class, 'participants']);

    Route::apiResource('schedules', ScheduleApiController::class);
    Route::get('/schedules/{id}/participants', [ScheduleApiController::class, 'participants']);

    Route::apiResource('participants', ParticipantApiController::class);
});