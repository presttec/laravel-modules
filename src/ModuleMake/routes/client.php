<?php


use Illuminate\Support\Facades\Route;
use Modules\ModuleMake\Core\Http\Controllers\Client\DashboardController;

Route::middleware(['web', 'auth'])
    ->prefix('client/make/dashboard')
    ->name('modules.make.client.dashboard.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, '__invoke'])->name('index');
    });
