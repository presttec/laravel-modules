<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\Support;

use RuntimeException;
use Exception;
use Throwable;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\ServiceProvider;
use App\Services\Models\AdminModuleService;

final class ModuleScaffolder
{
    private const AZURE_WORK_ITEM_COLLECTIONS = [
        'bug' => 'bugs',
        'change-request' => 'change_requests',
        'feature' => 'features',
        'impediment' => 'impediments',
        'issue' => 'issues',
        'product-backlog-item' => 'product_backlog_items',
        'requirement' => 'requirements',
        'review' => 'reviews',
        'risk' => 'risks',
        'task' => 'tasks',
        'test-case' => 'test_cases',
        'test-plan' => 'test_plans',
        'test-suite' => 'test_suites',
        'user-story' => 'user_stories',
    ];

    private $paths;

    private $manifests;

    private $directoryCleaner;

    private $moduleStubPath;

    private $controllerStubPath;

    private $routeStubPath;

    private $providerStubPath;

    private $settingsStubPath;

    private $bootstrapProvidersPath;

    private $registerProvider;

    public function __construct(
        ModulePaths $paths,
        ModuleManifestStore $manifests,
        ModuleDirectoryCleaner $directoryCleaner,
        $moduleStubPath = null,
        $controllerStubPath = null,
        $routeStubPath = null,
        $providerStubPath = null,
        $settingsStubPath = null,
        $bootstrapProvidersPath = null
    ) {
        $this->paths = $paths;
        $this->manifests = $manifests;
        $this->directoryCleaner = $directoryCleaner;

        $stubsPath = dirname(dirname(__DIR__)).DIRECTORY_SEPARATOR.'stubs';
        $moduleStubPath = $moduleStubPath === null
            ? $stubsPath.DIRECTORY_SEPARATOR.'module.stub'
            : $moduleStubPath;
        $controllerStubPath = $controllerStubPath === null
            ? $stubsPath.DIRECTORY_SEPARATOR.'module-controller.stub'
            : $controllerStubPath;
        $routeStubPath = $routeStubPath === null
            ? $stubsPath.DIRECTORY_SEPARATOR.'module-route.stub'
            : $routeStubPath;
        $providerStubPath = $providerStubPath === null
            ? $stubsPath.DIRECTORY_SEPARATOR.'module-provider.stub'
            : $providerStubPath;
        $settingsStubPath = $settingsStubPath === null ? $stubsPath : $settingsStubPath;

        $projectPath = $this->projectPath();
        $registerProvider = $bootstrapProvidersPath !== null;
        $bootstrapProvidersPath = $bootstrapProvidersPath === null
            ? $projectPath.DIRECTORY_SEPARATOR.'bootstrap'.DIRECTORY_SEPARATOR.'providers.php'
            : $bootstrapProvidersPath;

        $this->moduleStubPath = $moduleStubPath;
        $this->controllerStubPath = $controllerStubPath;
        $this->routeStubPath = $routeStubPath;
        $this->providerStubPath = $providerStubPath;
        $this->settingsStubPath = $settingsStubPath;
        $this->bootstrapProvidersPath = $bootstrapProvidersPath;
        $this->registerProvider = $registerProvider
            || $this->normalizePath($this->paths->root()) === $this->normalizePath(
                $projectPath.DIRECTORY_SEPARATOR.'modules'
            );
    }

    public function create($name, $description)
    {
        $moduleStub = file_get_contents($this->moduleStubPath);

        if ($moduleStub === false) {
            throw new RuntimeException("Unable to read module stub: {$this->moduleStubPath}");
        }

        $controllerStub = file_get_contents($this->controllerStubPath);

        if ($controllerStub === false) {
            throw new RuntimeException("Unable to read module controller stub: {$this->controllerStubPath}");
        }

        $routeStub = file_get_contents($this->routeStubPath);

        if ($routeStub === false) {
            throw new RuntimeException("Unable to read module route stub: {$this->routeStubPath}");
        }

        $providerStub = file_get_contents($this->providerStubPath);

        if ($providerStub === false) {
            throw new RuntimeException("Unable to read module provider stub: {$this->providerStubPath}");
        }

        $settingControllerStub = $this->readSettingsStub('module-setting-controller.stub');
        $settingsServiceStub = $this->readSettingsStub('module-settings-service.stub');
        $settingRouteStub = $this->readSettingsStub('module-settings-route.stub');
        $indexSettingRequestStub = $this->readSettingsStub('module-admin-index-setting-request.stub');
        $updateSettingsRequestStub = $this->readSettingsStub('module-admin-update-settings-request.stub');
        $settingsViewStub = $this->readSettingsStub('module-settings-view.stub');
        $settingsBlueprintStub = $this->readSettingsStub('module-settings-blueprint.stub');
        $englishSettingsTranslations = $this->readSettingsStub('module-settings-en-language.stub');
        $portugueseSettingsTranslations = $this->readSettingsStub('module-settings-pt-br-language.stub');
        $progressStub = $this->readSettingsStub('module-progress.json.stub');
        $commandsStub = $this->readSettingsStub('module-commands.json.stub');
        $epicStub = $this->readSettingsStub('module-azure-epic.json.stub');

        $directory = $this->paths->moduleDirectory($name);

        if (!mkdir($directory, 0755, true)) {
            throw new RuntimeException("Unable to create module directory: {$directory}");
        }

        try {
            $controllerTypes = ['Web', 'Client', 'Admin', 'Webhook', 'Api'];

            $subdirectories = array_merge(
                array_map(function ($type) {
                    return 'core/Http/Controllers/'.$type;
                }, $controllerTypes),
                [
                    'core/Models',
                    'Providers',
                    'core/Http/Requests',
                    'core/Services',
                    'config',
                    'database/migrations',
                    'database/seeders',
                    'lang/en',
                    'lang/pt_BR',
                    'azure',
                    'resources/views/admin/settings',
                    'routes',
                    'tests/Feature',
                    'tests/Unit',
                ]
            );

            foreach ($subdirectories as $subdirectory) {
                $path = $directory.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $subdirectory);

                if (!mkdir($path, 0755, true) && !is_dir($path)) {
                    throw new RuntimeException("Unable to create module subdirectory: {$path}");
                }
            }

            foreach (['Feature', 'Unit'] as $testSuite) {
                $keepPath = $directory.DIRECTORY_SEPARATOR.'tests'
                    .DIRECTORY_SEPARATOR.$testSuite.DIRECTORY_SEPARATOR.'.gitkeep';

                if (file_put_contents($keepPath, '', LOCK_EX) === false) {
                    throw new RuntimeException("Unable to preserve module test directory: {$keepPath}");
                }
            }

            $blueprint = str_replace(
                ['{{ module_slug }}', '{{ module }}'],
                [$this->moduleSlug($name), $name],
                $settingsBlueprintStub
            );
            $blueprintMarkdownPath = $directory.DIRECTORY_SEPARATOR.'blueprint.md';

            if (file_put_contents($blueprintMarkdownPath, $blueprint, LOCK_EX) === false) {
                throw new RuntimeException("Unable to create module blueprint: {$blueprintMarkdownPath}");
            }

            $legacyBlueprintPath = $directory.DIRECTORY_SEPARATOR.'blueprint.txt';
            if (file_put_contents($legacyBlueprintPath, $blueprint, LOCK_EX) === false) {
                throw new RuntimeException("Unable to create compatibility module blueprint: {$legacyBlueprintPath}");
            }

            $now = $this->manifests->timestamp();
            $manifest = [
                'name' => $name,
                'description' => $this->manifests->normalizeDescription($description),
                'version' => '1.0.0',
                'enabled' => true,
                'showWeb' => true,
                'showClient' => true,
                'showSideBarClient' => true,
                'icon' => 'fa-solid fa-cube',
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $this->manifests->write($directory, $manifest);

            $progress = str_replace(
                ['{{ module }}', '{{ updated_at }}'],
                [$name, $now],
                $progressStub
            );
            $progressPath = $directory.DIRECTORY_SEPARATOR.'progress.json';

            $this->decodeJson($progress, 'Invalid module progress stub');

            if (file_put_contents($progressPath, $progress, LOCK_EX) === false) {
                throw new RuntimeException("Unable to create module progress file: {$progressPath}");
            }

            $commands = $this->decodeJson($commandsStub, 'Invalid module commands stub');

            if (
                ! is_array($commands)
                || (isset($commands['schema_version']) ? $commands['schema_version'] : null) !== 1
                || ! is_array(isset($commands['commands']) ? $commands['commands'] : null)
            ) {
                throw new RuntimeException('Invalid module commands stub.');
            }

            $commandsPath = $directory.DIRECTORY_SEPARATOR.'commands.json';
            if (file_put_contents($commandsPath, $commandsStub, LOCK_EX) === false) {
                throw new RuntimeException("Unable to create module commands file: {$commandsPath}");
            }

            $epic = $this->decodeJson($epicStub, 'Invalid module Azure Epic stub');

            if (
                ! is_array($epic)
                || (isset($epic['schema_version']) ? $epic['schema_version'] : null) !== 1
                || ! array_key_exists('id', $epic)
                || ! array_key_exists('title', $epic)
                || ! array_key_exists('url', $epic)
            ) {
                throw new RuntimeException('Invalid module Azure Epic stub.');
            }

            $epicPath = $directory.DIRECTORY_SEPARATOR.'azure'
                .DIRECTORY_SEPARATOR.'epic.json';
            if (file_put_contents($epicPath, $epicStub, LOCK_EX) === false) {
                throw new RuntimeException("Unable to create module Azure Epic file: {$epicPath}");
            }

            foreach (self::AZURE_WORK_ITEM_COLLECTIONS as $workItemType => $collection) {
                $workItemPath = $directory.DIRECTORY_SEPARATOR.'azure'
                    .DIRECTORY_SEPARATOR.$workItemType.'.json';
                $workItemMetadata = json_encode(
                    ['schema_version' => 1, $collection => []],
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                );
                if ($workItemMetadata === false) {
                    throw new RuntimeException(
                        'Unable to encode module Azure work item metadata: '.json_last_error_msg()
                    );
                }
                $workItemMetadata .= PHP_EOL;

                if (file_put_contents($workItemPath, $workItemMetadata, LOCK_EX) === false) {
                    throw new RuntimeException(
                        "Unable to create module Azure work item file: {$workItemPath}"
                    );
                }
            }

            $moduleClass = str_replace(
                ['{{ namespace }}', '{{ class }}', '{{ module }}'],
                ['Modules\\'.$name, $this->moduleClassName($name), $name],
                $moduleStub
            );
            $moduleClassName = $this->moduleClassName($name);
            $moduleClassPath = $directory.DIRECTORY_SEPARATOR.$moduleClassName.'.php';

            if (file_put_contents($moduleClassPath, $moduleClass, LOCK_EX) === false) {
                throw new RuntimeException("Unable to write module class: {$moduleClassPath}");
            }

            $settingsService = str_replace(
                '{{ module }}',
                $name,
                $settingsServiceStub
            );
            $settingsServicePath = $directory.DIRECTORY_SEPARATOR.'core'
                .DIRECTORY_SEPARATOR.'Services'
                .DIRECTORY_SEPARATOR.'ModuleSettingsService.php';

            if (file_put_contents($settingsServicePath, $settingsService, LOCK_EX) === false) {
                throw new RuntimeException("Unable to write module settings service: {$settingsServicePath}");
            }

            $providerName = 'ServiceProvider';
            $provider = str_replace(
                ['{{ namespace }}', '{{ class }}'],
                ['Modules\\'.$name.'\\Providers', $providerName],
                $providerStub
            );
            $providerPath = $directory.DIRECTORY_SEPARATOR.'Providers'
                .DIRECTORY_SEPARATOR.$providerName.'.php';

            if (file_put_contents($providerPath, $provider, LOCK_EX) === false) {
                throw new RuntimeException("Unable to write module provider: {$providerPath}");
            }

            foreach ($controllerTypes as $type) {
                if ($type === 'Web') {
                    $controllerName = 'HomeController';
                } elseif ($type === 'Client' || $type === 'Admin') {
                    $controllerName = 'DashboardController';
                } else {
                    $controllerName = $this->moduleClassName($name).$type.'Controller';
                }
                $controllerNamespace = 'Modules\\'.$name.'\\Core\\Http\\Controllers\\'.$type;
                $controller = str_replace(
                    ['{{ namespace }}', '{{ class }}'],
                    [$controllerNamespace, $controllerName],
                    $controllerStub
                );
                $controllerPath = $directory.DIRECTORY_SEPARATOR.'core'
                    .DIRECTORY_SEPARATOR.'Http'
                    .DIRECTORY_SEPARATOR.'Controllers'.DIRECTORY_SEPARATOR.$type
                    .DIRECTORY_SEPARATOR.$controllerName.'.php';

                if (file_put_contents($controllerPath, $controller, LOCK_EX) === false) {
                    throw new RuntimeException("Unable to write module controller: {$controllerPath}");
                }

                $route = str_replace(
                    [
                        '{{ controller }}',
                        '{{ controller_class }}',
                        '{{ middleware }}',
                        '{{ prefix }}',
                        '{{ name_prefix }}',
                        '{{ overview_route }}',
                    ],
                    [
                        $controllerNamespace.'\\'.$controllerName,
                        $controllerName,
                        $this->routeMiddleware($type),
                        $this->routePrefix($name, $type),
                        'modules.'.$this->moduleSlug($name).'.'.strtolower($type)
                            .($type === 'Client' ? '.dashboard' : ''),
                        $type === 'Admin'
                            ? '\\App\\Support\\ModuleOverviewRouteRegistrar::register('
                                .var_export($this->moduleSlug($name), true).', '.var_export($name, true).');'
                            : '',
                    ],
                    $routeStub
                );
                $routePath = $directory.DIRECTORY_SEPARATOR.'routes'
                    .DIRECTORY_SEPARATOR.strtolower($type).'.php';

                if (file_put_contents($routePath, $route, LOCK_EX) === false) {
                    throw new RuntimeException("Unable to write module route: {$routePath}");
                }
            }

            $moduleClassName = $this->moduleClassName($name);
            $moduleSlug = $this->moduleSlug($name);
            $moduleAlias = $this->moduleAlias($name);
            $settingController = str_replace(
                ['{{ module }}', '{{ class }}', '{{ module_slug }}', '{{ module_alias }}'],
                [$name, $moduleClassName, $moduleSlug, $moduleAlias],
                $settingControllerStub
            );
            $settingControllerPath = $directory.DIRECTORY_SEPARATOR.'core'
                .DIRECTORY_SEPARATOR.'Http'
                .DIRECTORY_SEPARATOR.'Controllers'.DIRECTORY_SEPARATOR.'Admin'
                .DIRECTORY_SEPARATOR.'SettingController.php';

            if (file_put_contents($settingControllerPath, $settingController, LOCK_EX) === false) {
                throw new RuntimeException("Unable to write module setting controller: {$settingControllerPath}");
            }

            foreach ([
                'AdminIndexSettingRequest.php' => $indexSettingRequestStub,
                'AdminUpdateModuleSettingsRequest.php' => $updateSettingsRequestStub,
            ] as $requestFile => $requestStub) {
                $request = str_replace('{{ module }}', $name, $requestStub);
                $requestPath = $directory.DIRECTORY_SEPARATOR.'core'
                    .DIRECTORY_SEPARATOR.'Http'
                    .DIRECTORY_SEPARATOR.'Requests'.DIRECTORY_SEPARATOR.$requestFile;

                if (file_put_contents($requestPath, $request, LOCK_EX) === false) {
                    throw new RuntimeException("Unable to write module setting request: {$requestPath}");
                }
            }

            $settingsView = str_replace(
                ['{{ module_slug }}', '{{ module_alias }}'],
                [$moduleSlug, $moduleAlias],
                $settingsViewStub
            );
            $settingsViewPath = $directory.DIRECTORY_SEPARATOR.'resources'
                .DIRECTORY_SEPARATOR.'views'.DIRECTORY_SEPARATOR.'admin'
                .DIRECTORY_SEPARATOR.'settings'.DIRECTORY_SEPARATOR.'index.blade.php';

            if (file_put_contents($settingsViewPath, $settingsView, LOCK_EX) === false) {
                throw new RuntimeException("Unable to write module settings view: {$settingsViewPath}");
            }

            foreach ([
                'en' => $englishSettingsTranslations,
                'pt_BR' => $portugueseSettingsTranslations,
            ] as $locale => $translations) {
                $translationPath = $directory.DIRECTORY_SEPARATOR.'lang'
                    .DIRECTORY_SEPARATOR.$locale.DIRECTORY_SEPARATOR.'module.php';

                if (file_put_contents($translationPath, $translations, LOCK_EX) === false) {
                    throw new RuntimeException("Unable to write module translations: {$translationPath}");
                }
            }

            $settingsRoute = str_replace(
                ['{{ module }}', '{{ module_slug }}'],
                [$name, $moduleSlug],
                $settingRouteStub
            );
            $settingsRoutePath = $directory.DIRECTORY_SEPARATOR.'routes'
                .DIRECTORY_SEPARATOR.'settings.php';

            if (file_put_contents($settingsRoutePath, $settingsRoute, LOCK_EX) === false) {
                throw new RuntimeException("Unable to write module settings route: {$settingsRoutePath}");
            }

            if ($this->registerProvider) {
                if (Artisan::call('route:clear') !== 0) {
                    throw new RuntimeException('Unable to clear route cache for the new module.');
                }

                $this->registerProvider('Modules\\'.$name.'\\Providers\\'.$providerName);
            }
        } catch (Exception $exception) {
            $this->directoryCleaner->remove($directory);
            throw $exception;
        } catch (Throwable $exception) {
            $this->directoryCleaner->remove($directory);
            throw $exception;
        }

        return $manifest;
    }

    private function projectPath()
    {
        return function_exists('base_path') && app()->bound('path.base')
            ? base_path()
            : dirname(dirname(__DIR__));
    }

    private function readSettingsStub($name)
    {
        $path = $this->settingsStubPath.DIRECTORY_SEPARATOR.$name;
        $stub = file_get_contents($path);

        if ($stub === false) {
            throw new RuntimeException("Unable to read module stub: {$path}");
        }

        return $stub;
    }

    private function normalizePath($path)
    {
        return rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path), DIRECTORY_SEPARATOR);
    }

    private function routeMiddleware($type)
    {
        if ($type === 'Client' || $type === 'Admin') {
            return "['web', 'auth']";
        }

        if ($type === 'Api' || $type === 'Webhook') {
            return "['api']";
        }

        return "['web']";
    }

    private function routePrefix($name, $type)
    {
        $moduleSlug = $this->moduleSlug($name);
        $area = strtolower($type);

        if ($type === 'Api') {
            return 'api/'.$moduleSlug;
        }

        if ($type === 'Webhook') {
            return 'webhooks/'.$moduleSlug;
        }

        if ($type === 'Web') {
            return $moduleSlug;
        }

        if ($type === 'Client') {
            return 'client/'.$moduleSlug.'/dashboard';
        }

        return $area.'/'.$moduleSlug;
    }

    private function moduleSlug($name)
    {
        return AdminModuleService::routeSlug($name);
    }

    private function moduleClassName($name)
    {
        return substr($name, 0, strlen('Custom')) === 'Custom' && strlen($name) > strlen('Custom')
            ? substr($name, strlen('Custom'))
            : $name;
    }

    private function moduleAlias($name)
    {
        $name = preg_replace('/([A-Z])([A-Z][a-z])/', '$1-$2', $name);
        $name = preg_replace('/([a-z0-9])([A-Z])/', '$1-$2', $name);

        return strtolower(str_replace('_', '-', $name));
    }

    private function decodeJson($contents, $errorMessage)
    {
        $decoded = json_decode($contents, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException($errorMessage.': '.json_last_error_msg());
        }

        return $decoded;
    }

    private function registerProvider($providerClass)
    {
        if (method_exists('Illuminate\Support\ServiceProvider', 'addProviderToBootstrapFile')) {
            if (! ServiceProvider::addProviderToBootstrapFile(
                $providerClass,
                $this->bootstrapProvidersPath
            )) {
                throw new RuntimeException('Unable to register module service provider.');
            }

            return;
        }

        $configPath = $this->projectPath().DIRECTORY_SEPARATOR.'config'
            .DIRECTORY_SEPARATOR.'app.php';
        $contents = file_get_contents($configPath);

        if ($contents === false) {
            throw new RuntimeException("Unable to read application provider configuration: {$configPath}");
        }

        if (strpos($contents, $providerClass) !== false) {
            return;
        }

        $updated = preg_replace_callback(
            '/([\'"]providers[\'"]\s*=>\s*\[)/',
            function ($matches) use ($providerClass) {
                return $matches[1].PHP_EOL.'        \\'.$providerClass.'::class,';
            },
            $contents,
            1,
            $count
        );

        if ($count !== 1 || $updated === null) {
            throw new RuntimeException("Unable to locate the application providers array: {$configPath}");
        }

        if (file_put_contents($configPath, $updated, LOCK_EX) === false) {
            throw new RuntimeException("Unable to register module service provider in: {$configPath}");
        }
    }
}
