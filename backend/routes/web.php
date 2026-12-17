<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BadgeController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ShowcaseController;
use App\Http\Controllers\Admin\SocialLinkController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/links');

Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/', [ProfileController::class, 'edit']);
        Route::put('/', [ProfileController::class, 'update']);

        Route::get('/settings', [SettingsController::class, 'edit']);
        Route::put('/settings', [SettingsController::class, 'update']);

        Route::get('/showcase', [ShowcaseController::class, 'edit']);
        Route::put('/showcase', [ShowcaseController::class, 'update']);

        Route::resource('badges', BadgeController::class)->except('show');
        Route::post('/badges/{badge}/move/{direction}', [BadgeController::class, 'move'])
            ->whereIn('direction', ['up', 'down']);

        Route::resource('links', SocialLinkController::class)->except('show');
        Route::post('/links/{link}/move/{direction}', [SocialLinkController::class, 'move'])
            ->whereIn('direction', ['up', 'down']);
    });
});
