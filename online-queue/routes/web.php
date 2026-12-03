<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\QueueController;
use App\Http\Controllers\PublicQueueController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicQueueController::class, 'index'])->name('queue.public');

Route::get('/api/queues/status', [PublicQueueController::class, 'status'])->name('api.queues.status');

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [QueueController::class, 'index'])->name('dashboard');
        Route::post('/queues/next', [QueueController::class, 'next'])->name('queues.next');
        Route::post('/queues/previous', [QueueController::class, 'previous'])->name('queues.previous');
        Route::post('/queues/store', [QueueController::class, 'store'])->name('queues.store');
    });
});