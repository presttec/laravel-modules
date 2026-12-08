<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


use Illuminate\Support\Facades\Route;
use Modules\CustomMake\Core\Http\Controllers\Web\HomeController;

Route::middleware(['web'])
    ->prefix('make')
    ->name('modules.make.web.')
    ->group(function (): void {
        Route::get('/', [HomeController::class, '__invoke'])->name('index');
    });
