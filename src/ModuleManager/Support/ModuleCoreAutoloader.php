<?php

namespace Modules\Support;

use Composer\Autoload\ClassLoader;
use Closure;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use RuntimeException;

final class ModuleCoreAutoloader
{
    public static function registerProviderModule(ServiceProvider $provider): void
    {
        self::registerModule(self::resolveProviderModulePath($provider));
    }

    public static function registerModule(string $modulePath): void
    {
        $modulePath = rtrim($modulePath, DIRECTORY_SEPARATOR);
        $corePath = self::resolveCorePath($modulePath);

        $autoloaders = ClassLoader::getRegisteredLoaders();

        if ($autoloaders === []) {
            throw new RuntimeException('Composer autoloader is not registered.');
        }

        $namespace = 'Modules\\'.basename($modulePath).'\\Core\\';

        foreach ($autoloaders as $loader) {
            $registeredPaths = $loader->getPrefixesPsr4()[$namespace] ?? [];

            if (! \in_array($corePath, $registeredPaths, true)) {
                $loader->addPsr4($namespace, $corePath);
            }
        }
    }

    public static function bootProviderModule(
        ServiceProvider $provider,
        ?ModuleManifestStore $manifests,
        array $routes,
        array $commands,
        array $seeders,
        Closure $providerMethod,
        array $options = [],
    ): bool {
        $modulePath = self::resolveProviderModulePath($provider);
        $moduleName = basename($modulePath);
        $enabled = $manifests === null ? true : $manifests->read($modulePath)['enabled'];
        $corePath = self::resolveCorePath($modulePath);
        $viewPath = $modulePath.DIRECTORY_SEPARATOR.'resources'.DIRECTORY_SEPARATOR.'views';
        $translationPath = $modulePath.DIRECTORY_SEPARATOR.'lang';

        if (($options['load_views_without_directory'] ?? false) || is_dir($viewPath)) {
            $providerMethod('loadViewsFrom', [$viewPath, Str::kebab($moduleName)]);
        }

        if ($options['load_translations'] ?? false) {
            if (($options['load_translations_without_directory'] ?? false) || is_dir($translationPath)) {
                $translationNamespace = $options['translation_namespace'] ?? Str::kebab($moduleName);
                $providerMethod('loadTranslationsFrom', [$translationPath, $translationNamespace]);
            }
        }

        if ($options['load_console_routes'] ?? false) {
            require_once $modulePath.DIRECTORY_SEPARATOR.'routes'.DIRECTORY_SEPARATOR.'console.php';
        }

        if (! app()->routesAreCached()) {
            if ($options['load_settings_routes'] ?? ($manifests !== null)) {
                $settingsPath = $modulePath.DIRECTORY_SEPARATOR.'routes'.DIRECTORY_SEPARATOR.'settings.php';

                if (is_file($settingsPath)) {
                    $providerMethod('loadRoutesFrom', [$settingsPath]);
                }
            }

            if ($enabled) {
                foreach ($routes as $routeFile) {
                    $path = $modulePath.DIRECTORY_SEPARATOR.'routes'.DIRECTORY_SEPARATOR.$routeFile.'.php';

                    if (is_file($path)) {
                        $providerMethod('loadRoutesFrom', [$path]);
                    }
                }
            }
        }

        if (! $enabled && ! ($options['continue_when_disabled'] ?? false)) {
            return false;
        }

        if ($options['register_seeders'] ?? ($manifests !== null)) {
            $registeredSeeders = config('modules.seeders', []);
            config([
                'modules.seeders' => array_values(array_unique([
                    ...$registeredSeeders,
                    ...$seeders,
                ])),
            ]);
        }

        $migrationPath = $modulePath.DIRECTORY_SEPARATOR
            .($options['migration_directory'] ?? 'database/migrations');
        $providerMethod('loadMigrationsFrom', [$migrationPath]);

        $registerObservers = static function () use ($corePath, $moduleName): void {
            $moduleNamespace = 'Modules\\'.$moduleName.'\\Core';

            app(ObserverRegistrationSupport::class)->registerObservers(
                $corePath.DIRECTORY_SEPARATOR.'Models',
                $moduleNamespace.'\\Models',
                $moduleNamespace.'\\Observers',
            );
        };

        if (($options['register_observers_before_commands'] ?? false)) {
            $registerObservers();
        }

        if (app()->runningInConsole() && $commands !== []) {
            $providerMethod('commands', [$commands]);
        }

        if (! ($options['register_observers_before_commands'] ?? false)) {
            $registerObservers();
        }

        return $enabled;
    }

    private static function resolveProviderModulePath(ServiceProvider $provider): string
    {
        $reflection = new \ReflectionClass($provider);
        $providerFile = $reflection->getFileName();

        if ($providerFile === false) {
            throw new RuntimeException('Unable to resolve the module provider file.');
        }

        $modulePath = dirname($providerFile);

        while (! is_file($modulePath.DIRECTORY_SEPARATOR.'module.json')) {
            $parentPath = dirname($modulePath);

            if ($parentPath === $modulePath) {
                throw new RuntimeException("Unable to find module.json for provider: {$providerFile}");
            }

            $modulePath = $parentPath;
        }

        return $modulePath;
    }

    private static function resolveCorePath(string $modulePath): string
    {
        foreach (['core', 'Core'] as $directory) {
            $corePath = $modulePath.DIRECTORY_SEPARATOR.$directory;

            if (is_dir($corePath)) {
                return $corePath;
            }
        }

        throw new RuntimeException(
            'Module Core directory not found: '.$modulePath.DIRECTORY_SEPARATOR.'core'
        );
    }
}
