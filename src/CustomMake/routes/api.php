<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


use Illuminate\Support\Facades\Route;
use Modules\CustomMake\Core\Http\Controllers\Api\MakeApiController;
use Modules\CustomMake\Support\MakeCommandCatalog;

Route::middleware(['api', 'admin', 'throttle:10,1'])
    ->prefix('api/make')
    ->name('modules.make.api.')
    ->group(function (): void {
        Route::get('/', [MakeApiController::class, '__invoke'])->name('index');

        foreach (MakeCommandCatalog::commands() as $command) {
            $slug = MakeCommandCatalog::slug($command);
            $controller = MakeCommandCatalog::controllerClass($command, 'Api');

            Route::post('commands/'.$slug, [$controller, '__invoke'])
                ->name('commands.'.$slug);
        }
    });
