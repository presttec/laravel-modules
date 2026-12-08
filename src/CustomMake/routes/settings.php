<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


use Illuminate\Support\Facades\Route;
use Modules\CustomMake\Core\Http\Controllers\Admin\SettingController;

Route::middleware(['web', 'auth', 'admin'])
    ->prefix('admin/make/settings')
    ->name('modules.make.admin.settings.')
    ->group(function (): void {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::put('/', [SettingController::class, 'update'])->name('update');
    });
