<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


namespace Modules\ModuleMake\Providers;

use Illuminate\Support\ServiceProvider as LaravelServiceProvider;
use Modules\Support\ModuleCoreAutoloader;
use Modules\Support\ModuleManifestStore;

class ServiceProvider extends LaravelServiceProvider
{
    protected array $commands = [];

    protected array $seeders = [];

    protected array $routes = ['web', 'client', 'admin', 'api', 'webhook'];

    public function register(): void
    {
        ModuleCoreAutoloader::registerProviderModule($this);
        $registeredSeeders = config('modules.seeders', []);

        config(['modules.seeders' => array_values(array_unique([
            ...$registeredSeeders,
            ...$this->seeders,
        ]))]);
    }


    public function boot(ModuleManifestStore $manifests): void
    {
        ModuleCoreAutoloader::bootProviderModule(
            $this,
            $manifests,
            $this->routes,
            $this->commands,
            $this->seeders,
            function (string $method, array $arguments): mixed {
                if ($method === 'routesAreCached') {
                    return $this->app->routesAreCached();
                }

                if ($method === 'runningInConsole') {
                    return $this->app->runningInConsole();
                }

                $this->{$method}(...$arguments);
                return null;
            },
            [
                'load_console_routes' => true,
                'continue_when_disabled' => true,
                'register_seeders' => false,
            ],
        );
    }
}
