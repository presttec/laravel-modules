<?php

namespace Modules;

use Illuminate\Support\ServiceProvider;
use Modules\Console\Commands\Make\MakeCommandRegistrar;
use Modules\ModuleMake\Providers\ServiceProvider as ModuleMakeServiceProvider;
use Modules\Console\Commands\ModuleCreateCommand;
use Modules\Console\Commands\ModuleDeleteCommand;
use Modules\Console\Commands\ModuleDisableCommand;
use Modules\Console\Commands\ModuleEnableCommand;
use Modules\Console\Commands\ModuleListCommand;
use Modules\Console\Commands\ModuleShowCommand;
use Modules\Console\Commands\ModuleUpdateCommand;

class ModulesServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            dirname(__DIR__, 2).'/config/modules.php',
            'modules'
        );

        $this->app->register(ModuleMakeServiceProvider::class);
    }

    public function boot()
    {
        $this->publishes([
            dirname(__DIR__, 2).'/config/modules.php' => config_path('modules.php'),
        ], 'laravel-modules-config');

        if ($this->app->runningInConsole()) {
            $this->commands([
                ModuleCreateCommand::class,
                ModuleDeleteCommand::class,
                ModuleDisableCommand::class,
                ModuleEnableCommand::class,
                ModuleListCommand::class,
                ModuleShowCommand::class,
                ModuleUpdateCommand::class,
            ]);

            MakeCommandRegistrar::register();
        }
    }
}
