<?php

use App\Http\Controllers\Api\PlayoutApiController;
use Illuminate\Support\Facades\Route;

// Public live broadcast status (for website ticker / auto-refresh / smart TV apps)
Route::get('/broadcast/live-status', [PlayoutApiController::class, 'publicLiveStatus']);

// VPS Auto Playout Engine API (authenticated with X-Playout-Token or ?token=)
Route::prefix('playout')->group(function () {
    Route::get('/status', [PlayoutApiController::class, 'status']);
    Route::get('/rundown', [PlayoutApiController::class, 'rundown']);
    Route::get('/playlist.m3u', [PlayoutApiController::class, 'playlistM3u']);
    Route::post('/heartbeat', [PlayoutApiController::class, 'heartbeat']);
    Route::post('/log', [PlayoutApiController::class, 'logEvent']);
});
