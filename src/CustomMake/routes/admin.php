<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


use App\Support\ModuleOverviewRouteRegistrar;
use Illuminate\Support\Facades\Route;
use Modules\CustomMake\Core\Http\Controllers\Admin\DashboardController;
use Modules\CustomMake\Core\Http\Controllers\Admin\MakeAdminController;
use Modules\CustomMake\Support\MakeCommandCatalog;

Route::middleware(['web', 'auth', 'admin'])
    ->prefix('admin/make')
    ->name('modules.make.admin.')
    ->group(function (): void {
        Route::get('/', [MakeAdminController::class, '__invoke'])->name('index');

        foreach (MakeCommandCatalog::commands() as $command) {
            $slug = MakeCommandCatalog::slug($command);
            $controller = MakeCommandCatalog::controllerClass($command, 'Admin');

            Route::post('commands/'.$slug, [$controller, '__invoke'])
                ->middleware('throttle:10,1')
                ->name('commands.'.$slug);
        }
    });

Route::middleware(['web', 'auth', 'admin'])
    ->prefix('admin/make/dashboard')
    ->name('modules.make.admin.dashboard.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, '__invoke'])->name('index');
    });

ModuleOverviewRouteRegistrar::register('make', 'CustomMake');
