<?php


use Illuminate\Support\Facades\Route;
use Modules\ModuleMake\Core\Http\Controllers\Web\HomeController;

Route::middleware(['web'])
    ->prefix('make')
    ->name('modules.make.web.')
    ->group(function (): void {
        Route::get('/', [HomeController::class, '__invoke'])->name('index');
    });
