<?php


use Illuminate\Support\Facades\Route;
use Modules\ModuleMake\Core\Http\Controllers\Admin\SettingController;

Route::middleware(['web', 'auth', 'admin'])
    ->prefix('admin/make/settings')
    ->name('modules.make.admin.settings.')
    ->group(function (): void {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::put('/', [SettingController::class, 'update'])->name('update');
    });
