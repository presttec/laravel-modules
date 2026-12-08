<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


use Illuminate\Support\Facades\Route;
use Modules\ModuleMake\Core\Http\Controllers\Client\DashboardController;

Route::middleware(['web', 'auth'])
    ->prefix('client/make/dashboard')
    ->name('modules.make.client.dashboard.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, '__invoke'])->name('index');
    });
