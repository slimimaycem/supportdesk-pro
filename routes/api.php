<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

    Route::middleware(['auth:sanctum', 'active'])->group(function (): void {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/tickets', [TicketController::class, 'index'])->middleware('abilities:tickets:read');
        Route::post('/tickets', [TicketController::class, 'store'])->middleware('abilities:tickets:write');
        Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->middleware('abilities:tickets:read');
        Route::patch('/tickets/{ticket}', [TicketController::class, 'update'])->middleware('abilities:tickets:write');
        Route::post('/tickets/{ticket}/comments', [TicketController::class, 'comment'])->middleware('abilities:tickets:write');
    });
});
