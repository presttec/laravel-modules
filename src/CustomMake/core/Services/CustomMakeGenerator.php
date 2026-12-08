<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


namespace Modules\CustomMake\Core\Services;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use InvalidArgumentException;
use JsonException;
use RuntimeException;

final class CustomMakeGenerator
{
    private const GENERATORS = [
        'cast' => ['path' => 'Casts', 'stub' => 'cast.stub'],
        'channel' => ['path' => 'Broadcasting', 'stub' => 'channel.stub'],
        'class' => ['path' => '', 'stub' => 'class.stub'],
        'command' => ['path' => 'Console/Commands', 'stub' => 'console.stub'],
        'component' => ['path' => 'View/Components', 'stub' => 'view-component.stub'],
        'controller' => ['path' => 'Http/Controllers', 'stub' => 'controller.stub'],
        'enum' => ['path' => 'Enums', 'stub' => 'enum.stub'],
        'event' => ['path' => 'Events', 'stub' => 'event.stub'],
        'exception' => ['path' => 'Exceptions', 'stub' => 'exception.stub'],
        'factory' => ['path' => 'Database/Factories', 'stub' => 'factory.stub'],
        'interface' => ['path' => 'Contracts', 'stub' => 'interface.stub'],
        'job' => ['path' => 'Jobs', 'stub' => 'job.stub'],
        'job-middleware' => ['path' => 'Jobs/Middleware', 'stub' => 'job.middleware.stub'],
        'listener' => ['path' => 'Listeners', 'stub' => 'listener.stub'],
        'mail' => ['path' => 'Mail', 'stub' => 'mail.stub'],
        'middleware' => ['path' => 'Http/Middleware', 'stub' => 'middleware.stub'],
        'model' => ['path' => 'Models', 'stub' => 'model.stub'],
        'notification' => ['path' => 'Notifications', 'stub' => 'notification.stub'],
        'observer' => ['path' => 'Observers', 'stub' => 'observer.plain.stub'],
        'policy' => ['path' => 'Policies', 'stub' => 'policy.plain.stub'],
        'provider' => ['path' => 'Providers', 'stub' => 'provider.stub'],
        'request' => ['path' => 'Http/Requests', 'stub' => 'request.stub'],
        'resource' => ['path' => 'Http/Resources', 'stub' => 'resource.stub'],
        'rule' => ['path' => 'Rules', 'stub' => 'rule.stub'],
        'scope' => ['path' => 'Models/Scopes', 'stub' => 'scope.stub'],
        'seeder' => ['path' => 'Database/Seeders', 'stub' => 'seeder.stub'],
        'service' => ['path' => 'Services', 'stub' => 'service.stub'],
        'test' => ['path' => 'Tests', 'stub' => 'test.stub'],
        'trait' => ['path' => 'Traits', 'stub' => 'trait.stub'],
        'view' => ['path' => 'resources/views', 'stub' => 'view.stub'],
    ];

    private const TABLE_MIGRATIONS = [
        'cache-table' => 'cache',
        'notifications-table' => 'notifications',
        'queue-batches-table' => 'job_batches',
        'queue-failed-table' => 'failed_jobs',
        'queue-table' => 'jobs',
        'session-table' => 'sessions',
    ];

    private readonly string $modulesPath;

    private readonly string $projectStubsPath;

    private readonly string $packageStubsPath;

    private readonly string $frameworkStubsPath;

    private readonly string $bootstrapProvidersPath;

    public function __construct(
        ?string $modulesPath = null,
        ?string $projectStubsPath = null,
        ?string $frameworkStubsPath = null,
        ?string $bootstrapProvidersPath = null,
    ) {
        $this->modulesPath = $modulesPath ?? base_path('modules');
        $this->projectStubsPath = $projectStubsPath ?? base_path('stubs');
        $this->packageStubsPath = dirname(__DIR__, 2).DIRECTORY_SEPARATOR.'stubs';
        $this->frameworkStubsPath = $frameworkStubsPath
            ?? base_path('vendor/laravel/framework/src/Illuminate/Foundation/Console/stubs');
        $this->bootstrapProvidersPath = $bootstrapProvidersPath
            ?? base_path('bootstrap/providers.php');
    }

    public function generate(
        string $type,
        string $module,
        ?string $name,
        array $options = [],
    ): string {
        $module = $this->normalizeModule($module);
        $modulePath = $this->resolveModulePath($module);

        if (array_key_exists($type, self::TABLE_MIGRATIONS)) {
            $table = self::TABLE_MIGRATIONS[$type];
            $name = 'create_'.$table.'_table';

            return $this->writeMigration($modulePath, $name, 'migration.create.stub', $table, $options);
        }

        if ($type === 'migration') {
            if ($name === null || $name === '') {
                throw new InvalidArgumentException('A migration name is required.');
            }

            $table = ($options['create'] ?? null) ?: (($options['table'] ?? null) ?: $this->inferTable($name));
            $stub = ! empty($options['create'])
                ? 'migration.create.stub'
                : (! empty($options['table']) ? 'migration.update.stub' : 'migration.stub');

            return $this->writeMigration($modulePath, $name, $stub, $table, $options);
        }

        if (! isset(self::GENERATORS[$type])) {
            throw new InvalidArgumentException("Unsupported custom-make generator: {$type}.");
        }

        if ($name === null || $name === '') {
            throw new InvalidArgumentException("A name is required for module-make:{$type}.");
        }

        if ($type === 'view') {
            return $this->writeView($modulePath, $name, $options);
        }

        $definition = self::GENERATORS[$type];
        $stubName = $this->selectStub($type, $definition['stub'], $options);
        $segments = $this->validateClassName($name);
        $class = array_pop($segments);
        if ($type === 'factory' && ! Str::endsWith($class, 'Factory')) {
            $class .= 'Factory';
        }
        $factory = $type === 'factory' ? Str::beforeLast($class, 'Factory') : $class;
        if ($factory === '') {
            $factory = $class;
        }
        $model = ($options['model'] ?? null) ?: ($type === 'factory' ? $factory : $class);
        $modelClass = $this->qualifyModel($module, (string) $model);
        $modelName = class_basename($modelClass);
        $directory = $definition['path'];
        $usesCore = $type !== 'provider';
        if ($usesCore) {
            $directory = 'core'.($directory === '' ? '' : '/'.$directory);
        }
        $namespaceDirectory = str_starts_with($directory, 'core/')
            ? 'Core/'.substr($directory, strlen('core/'))
            : $directory;
        $namespace = 'Modules\\'.$module
            .($namespaceDirectory === '' ? '' : '\\'.str_replace('/', '\\', $namespaceDirectory))
            .($segments === [] ? '' : '\\'.implode('\\', $segments));

        $path = $modulePath.DIRECTORY_SEPARATOR
            .($directory === '' ? '' : str_replace('/', DIRECTORY_SEPARATOR, $directory).DIRECTORY_SEPARATOR)
            .($segments === [] ? '' : implode(DIRECTORY_SEPARATOR, $segments).DIRECTORY_SEPARATOR)
            .$class.'.php';
        $companions = [];

        if ($type === 'controller' && ! empty($options['model'])) {
            foreach (['Store', 'Update'] as $requestPrefix) {
                $companions[] = $modulePath.DIRECTORY_SEPARATOR.'core'.DIRECTORY_SEPARATOR.'Http'
                    .DIRECTORY_SEPARATOR.'Requests'
                    .DIRECTORY_SEPARATOR.$requestPrefix.$modelName.'Request.php';
            }
        } elseif ($type === 'model' && ! empty($options['factory'])) {
            $companions[] = $modulePath.DIRECTORY_SEPARATOR.'core'.DIRECTORY_SEPARATOR.'Database'
                .DIRECTORY_SEPARATOR.'Factories'
                .DIRECTORY_SEPARATOR.($segments === [] ? '' : implode(DIRECTORY_SEPARATOR, $segments)
                    .DIRECTORY_SEPARATOR)
                .$class.'Factory.php';
        } elseif (in_array($type, ['component', 'mail'], true)
            || ($type === 'notification' && ! empty($options['markdown']))) {
            $viewSegments = $this->companionViewSegments($type, $segments, $class);
            $companions[] = $modulePath.DIRECTORY_SEPARATOR.'resources'.DIRECTORY_SEPARATOR.'views'
                .DIRECTORY_SEPARATOR.implode(DIRECTORY_SEPARATOR, $viewSegments).'.blade.php';
        }

        foreach ($companions as $companionPath) {
            $this->assertAvailable($companionPath, (bool) ($options['force'] ?? false));
        }

        $moduleCoreNamespace = 'Modules\\'.$module.($usesCore ? '\\Core' : '');
        $storeRequest = $moduleCoreNamespace.'\\Http\\Requests\\Store'.$modelName.'Request';
        $updateRequest = $moduleCoreNamespace.'\\Http\\Requests\\Update'.$modelName.'Request';
        $table = ($options['table'] ?? null) ?: Str::snake(Str::pluralStudly($modelName));
        if (! preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $table)) {
            throw new InvalidArgumentException('The table name must be a valid SQL identifier.');
        }
        $componentView = $type === 'component'
            ? Str::kebab($module).'::components.'.Str::kebab(implode('.', [...$segments, $class]))
            : Str::kebab($module).'::'.Str::kebab(
                $directory === '' ? $class : str_replace('/', '.', $directory.'.'.$class),
            );
        $replacements = [
            'namespace' => $namespace,
            'class' => $class,
            'rootNamespace' => 'App\\',
            'namespacedUserModel' => 'App\\Models\\User',
            'userModel' => 'App\\Models\\User',
            'namespacedModel' => $modelClass,
            'namespacedParentModel' => $modelClass,
            'namespacedRequests' => $storeRequest.";\nuse ".$updateRequest.';',
            'model' => $modelName,
            'primaryKey' => $this->primaryKeyName($table),
            'modelVariable' => Str::camel($modelName),
            'parentModel' => $modelName,
            'parentModelVariable' => Str::camel($modelName),
            'storeRequest' => $storeRequest,
            'updateRequest' => $updateRequest,
            'middleware' => '',
            'prefix' => '',
            'name_prefix' => '',
            'modelNamespace' => $moduleCoreNamespace.'\\Models',
            'service' => $moduleCoreNamespace.'\\Services\\'.$modelName.'Service',
            'user' => 'User',
            'factoryNamespace' => $moduleCoreNamespace.'\\Database\\Factories'
                .($segments === [] ? '' : '\\'.implode('\\', $segments)),
            'factory' => $type === 'model'
                ? (! empty($options['factory'])
                    ? "use HasFactory;\n\n    protected static function newFactory()\n    {\n        return \\".$moduleCoreNamespace
                        .'\\Database\\Factories\\'.($segments === [] ? '' : implode('\\', $segments).'\\')
                        .$class.'Factory::new();'."\n    }"
                    : '//')
                : $factory,
            'factoryImport' => ! empty($options['factory'])
                ? "use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;\n"
                : '',
            'command' => 'modules:'.$this->kebab($module).':'.$this->kebab($class),
            'subject' => Str::headline($class),
            'view' => match ($type) {
                'component' => "view('{$componentView}')",
                'mail' => Str::kebab($module).'::emails.'.Str::kebab($class),
                'notification' => Str::kebab($module).'::mail.'.Str::kebab($class),
                default => $componentView,
            },
            'event' => 'object',
            'eventNamespace' => 'object',
            'type' => ($options['backed'] ?? null) ?: 'string',
        ];

        $contents = $this->render($stubName, $replacements);

        if ($type === 'model') {
            $contents = str_replace('protected $table = null;', "protected \$table = '{$table}';", $contents);
        }

        if ($type === 'mail') {
            $mailView = Str::kebab($module).'::emails.'.Str::kebab($class);
            $contents = str_replace(
                "'view.name'",
                "'{$mailView}'",
                $contents,
            );
        }

        $this->writeFile($path, $contents, (bool) ($options['force'] ?? false));

        if ($type === 'provider') {
            ServiceProvider::addProviderToBootstrapFile(
                $namespace.'\\'.$class,
                $this->bootstrapProvidersPath,
            );
        }

        if ($type === 'observer' && ! empty($options['model'])) {
            $observerClass = $namespace.'\\'.$class;
            $this->registerObserver($modulePath, $modelClass, $observerClass);
        }

        if ($type === 'controller' && ! empty($options['model'])) {
            $requestNamespace = $moduleCoreNamespace.'\\Http\\Requests';

            foreach (['Store', 'Update'] as $requestPrefix) {
                $requestClass = $requestPrefix.$modelName.'Request';
                $requestPath = $modulePath.DIRECTORY_SEPARATOR.'core'.DIRECTORY_SEPARATOR.'Http'
                    .DIRECTORY_SEPARATOR.'Requests'
                    .DIRECTORY_SEPARATOR.$requestClass.'.php';
                $requestContents = $this->render('request.stub', [
                    'namespace' => $requestNamespace,
                    'class' => $requestClass,
                ]);
                $this->writeFile($requestPath, $requestContents, (bool) ($options['force'] ?? false));
            }
        }

        if (in_array($type, ['component', 'mail'], true)
            || ($type === 'notification' && ! empty($options['markdown']))) {
            $viewSegments = $this->companionViewSegments($type, $segments, $class);
            $this->writeView($modulePath, implode('.', $viewSegments), [
                'force' => $options['force'] ?? false,
                'extension' => 'blade.php',
            ]);
        }

        if ($type === 'model' && ! empty($options['factory'])) {
            $factoryName = $class.'Factory';
            $factoryPath = implode('/', [...$segments, $factoryName]);
            $this->generate('factory', $module, $factoryPath, [
                'force' => $options['force'] ?? false,
                'model' => $modelClass,
            ]);
        }

        return $path;
    }

    public function assertModuleExists(string $module): void
    {
        $this->resolveModulePath($this->normalizeModule($module));
    }

    private function normalizeModule(string $module): string
    {
        $module = Str::studly(str_replace(['-', '_'], ' ', trim($module)));

        if (! preg_match('/^[A-Z][A-Za-z0-9]*$/D', $module)) {
            throw new InvalidArgumentException('The module name must be a valid module identifier.');
        }

        return $module;
    }

    private function resolveModulePath(string $module): string
    {
        $path = $this->modulesPath.DIRECTORY_SEPARATOR.$module;
        $manifestPath = $path.DIRECTORY_SEPARATOR.'module.json';

        if (! is_file($manifestPath)) {
            throw new InvalidArgumentException("Module '{$module}' does not exist. Create it with module:create first.");
        }

        try {
            $manifest = json_decode((string) file_get_contents($manifestPath), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException("Module manifest is not valid JSON: {$manifestPath}", previous: $exception);
        }

        if (! is_array($manifest) || ($manifest['name'] ?? null) !== $module) {
            throw new RuntimeException("Module manifest is invalid: {$manifestPath}");
        }

        return $path;
    }

    private function validateClassName(string $name): array
    {
        $name = str_replace('\\', '/', trim($name, '\\/'));
        $segments = explode('/', $name);

        foreach ($segments as $segment) {
            if (! preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $segment)) {
                throw new InvalidArgumentException('The name must contain only valid PHP identifier segments.');
            }
        }

        return $segments;
    }

    private function selectStub(string $type, string $default, array $options): string
    {
        return match ($type) {
            'cast' => ! empty($options['inbound']) ? 'cast.inbound.stub' : $default,
            'controller' => $this->controllerStub($options),
            'enum' => in_array($options['backed'] ?? '', ['int', 'string'], true) ? 'enum.backed.stub' : $default,
            'job' => ! empty($options['queued']) ? 'job.queued.stub' : $default,
            'listener' => ! empty($options['queued']) ? 'listener.queued.stub' : $default,
            'mail' => ! empty($options['markdown']) ? 'markdown-mail.stub' : $default,
            'model' => ! empty($options['pivot']) ? 'model.pivot.stub' : $default,
            'notification' => ! empty($options['markdown']) ? 'markdown-notification.stub' : $default,
            'observer' => ! empty($options['model']) ? 'observer.stub' : $default,
            'policy' => ! empty($options['model']) ? 'policy.stub' : $default,
            'resource' => ! empty($options['collection']) ? 'resource-collection.stub' : $default,
            'rule' => ! empty($options['implicit']) ? 'rule.implicit.stub' : $default,
            'test' => ! empty($options['unit']) ? 'test.unit.stub' : $default,
            default => $default,
        };
    }

    private function controllerStub(array $options): string
    {
        if (! empty($options['invokable'])) {
            return 'controller.invokable.stub';
        }
        if (! empty($options['singleton'])) {
            return 'controller.singleton.stub';
        }
        if (! empty($options['model']) && ! empty($options['api'])) {
            return 'controller.model.api.stub';
        }
        if (! empty($options['model'])) {
            return 'controller.model.stub';
        }
        if (! empty($options['api'])) {
            return 'controller.api.stub';
        }
        if (! empty($options['resource'])) {
            return 'controller.stub';
        }

        return 'controller.plain.stub';
    }

    private function writeView(string $modulePath, string $name, array $options): string
    {
        $name = str_replace(['\\', '.'], '/', trim($name, '\\/.'));
        $segments = explode('/', $name);

        foreach ($segments as $segment) {
            if (! preg_match('/^[A-Za-z0-9_-]+$/D', $segment)) {
                throw new InvalidArgumentException('The view name contains an invalid path segment.');
            }
        }

        $extension = ($options['extension'] ?? null) ?: 'blade.php';
        if (! preg_match('/^[A-Za-z0-9.]+$/D', $extension)) {
            throw new InvalidArgumentException('The view extension is invalid.');
        }

        $path = $modulePath.DIRECTORY_SEPARATOR.'resources'.DIRECTORY_SEPARATOR.'views'
            .DIRECTORY_SEPARATOR.implode(DIRECTORY_SEPARATOR, $segments).'.'.$extension;
        $contents = $this->render('view.stub', ['quote' => 'Generated module view']);
        $this->writeFile($path, $contents, (bool) ($options['force'] ?? false));

        return $path;
    }

    private function writeMigration(
        string $modulePath,
        string $name,
        string $stub,
        ?string $table,
        array $options,
    ): string {
        $name = Str::snake(str_replace(['\\', '/', '-'], '_', trim($name, '\\/_-')));
        if (! preg_match('/^[a-z][a-z0-9_]*$/D', $name)) {
            throw new InvalidArgumentException('The migration name must contain only letters, numbers, and underscores.');
        }

        if ($table !== null && ! preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $table)) {
            throw new InvalidArgumentException('The table name must be a valid SQL identifier.');
        }

        $timestamp = date('Y_m_d_His');
        $path = $modulePath.DIRECTORY_SEPARATOR.'database'.DIRECTORY_SEPARATOR.'migrations'
            .DIRECTORY_SEPARATOR.$timestamp.'_'.$name.'.php';
        $contents = $this->render($stub, [
            'table' => $table ?? '',
            'primary_key' => $table === null ? '' : $this->primaryKeyName($table),
        ]);
        $this->writeFile($path, $contents, (bool) ($options['force'] ?? false));

        return $path;
    }

    private function inferTable(string $name): ?string
    {
        if (preg_match('/^create_(.+)_table$/', Str::snake($name), $matches)) {
            return $matches[1];
        }

        if (preg_match('/_to_(.+)_table$/', Str::snake($name), $matches)) {
            return $matches[1];
        }

        return null;
    }

    private function primaryKeyName(string $table): string
    {
        $singular = match ($table) {
            'dns', 'whois' => $table,
            'speed_limit_caches' => 'speed_limit_cache',
            default => Str::snake(Str::singular($table)),
        };

        return $singular.'_id';
    }

    private function qualifyModel(string $module, string $model): string
    {
        $model = trim(str_replace('/', '\\', $model), '\\');
        if (str_starts_with($model, 'Modules\\')) {
            $segments = explode('\\', $model);
            if (($segments[2] ?? null) === 'Models') {
                array_splice($segments, 2, 0, ['Core']);

                return implode('\\', $segments);
            }

            return $model;
        }

        if (str_contains($model, '\\')) {
            return 'Modules\\'.$module.'\\'.$model;
        }

        $moduleCoreNamespace = 'Modules\\'.$module.'\\Core';

        if (str_starts_with($model, 'Core\\')) {
            return 'Modules\\'.$module.'\\'.$model;
        }

        if (str_contains($model, '\\')) {
            return $moduleCoreNamespace.'\\'.$model;
        }

        return $moduleCoreNamespace.'\\Models\\'.$model;
    }

    private function companionViewSegments(string $type, array $segments, string $class): array
    {
        $segments = match ($type) {
            'component' => ['components', ...$segments, $class],
            'mail' => ['emails', $class],
            default => ['mail', $class],
        };

        return array_map(Str::kebab(...), $segments);
    }

    private function render(string $stubName, array $replacements): string
    {
        $stubPath = $this->projectStubsPath.DIRECTORY_SEPARATOR.$stubName;
        if (! is_file($stubPath)) {
            $stubPath = $this->packageStubsPath.DIRECTORY_SEPARATOR.$stubName;
        }

        if (! is_file($stubPath)) {
            $stubPath = $this->frameworkStubsPath.DIRECTORY_SEPARATOR.$stubName;
        }

        if (! is_file($stubPath)) {
            throw new RuntimeException("Unable to find generator stub: {$stubName}");
        }

        $contents = file_get_contents($stubPath);
        if ($contents === false) {
            throw new RuntimeException("Unable to read generator stub: {$stubPath}");
        }

        foreach ($replacements as $key => $value) {
            $contents = str_replace(
                ['{{ '.$key.' }}', '{{'.$key.'}}'],
                (string) $value,
                $contents,
            );
        }

        if (preg_match('/\{\{\s*[^}]+\s*\}\}/', $contents, $unresolved)) {
            throw new RuntimeException("Stub '{$stubName}' contains an unresolved placeholder: {$unresolved[0]}");
        }

        return $contents;
    }

    private function writeFile(string $path, string $contents, bool $force): void
    {
        $this->assertAvailable($path, $force);

        $directory = dirname($path);
        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException("Unable to create directory: {$directory}");
        }

        if (file_put_contents($path, $contents, LOCK_EX) === false) {
            throw new RuntimeException("Unable to write generated file: {$path}");
        }
    }

    private function registerObserver(string $modulePath, string $modelClass, string $observerClass): void
    {
        $providerPaths = glob($modulePath.DIRECTORY_SEPARATOR.'Providers'
            .DIRECTORY_SEPARATOR.'*Provider.php') ?: [];
        if ($providerPaths === []) {
            return;
        }

        $providerPath = $providerPaths[0];
        $contents = file_get_contents($providerPath);
        if ($contents === false) {
            throw new RuntimeException("Unable to read module provider: {$providerPath}");
        }

        $entry = $modelClass.'::class => '.$observerClass.'::class,';
        $moduleNamespace = Str::beforeLast(Str::beforeLast($modelClass, '\\'), '\\');

        $supportImport = 'use App\\Support\\ObserverRegistrationSupport;';
        if (! str_contains($contents, $supportImport)) {
            $contents = preg_replace(
                '/(namespace\s+[^;]+;\s*)/',
                '$1'."\n".$supportImport."\n",
                $contents,
                1,
            ) ?? $contents;
        }

        $modelDirectory = "dirname(__DIR__).'/core/Models'";
        $supportCall = "app(ObserverRegistrationSupport::class)->registerObservers(\n"
            .'            '.$modelDirectory.",\n"
            ."            '{$moduleNamespace}\\Models',\n"
            ."            '{$moduleNamespace}\\Observers',\n"
            .'        );';

        if (! str_contains($contents, 'app(ObserverRegistrationSupport::class)->registerObservers(')) {
            $contents = preg_replace(
                '/(\bpublic\s+function\s+boot\s*\([^)]*\)\s*:\s*void\s*\{)/',
                '$1'."\n        ".$supportCall."\n",
                $contents,
                1,
            ) ?? $contents;
        }

        if (preg_match('/protected\s+array\s+\$observers\s*=\s*\[(.*?)\]\s*;/s', $contents, $matches)
            && ! str_contains($contents, $entry)) {
            $indent = "\n        ";
            $existing = trim($matches[1]);
            $registration = $existing === '' ? $indent.$entry : $indent.$existing."\n        ".$entry;
            $replacement = 'protected array $observers = ['.$registration."\n    ];";
            $contents = preg_replace(
                '/protected\s+array\s+\$observers\s*=\s*\[.*?\]\s*;/s',
                $replacement,
                $contents,
                1,
            ) ?? $contents;
        }

        if (file_put_contents($providerPath, $contents, LOCK_EX) === false) {
            throw new RuntimeException("Unable to register observer in module provider: {$providerPath}");
        }
    }

    private function assertAvailable(string $path, bool $force): void
    {
        if (is_file($path) && ! $force) {
            throw new InvalidArgumentException("File already exists: {$path}");
        }
    }

    private function kebab(string $value): string
    {
        return Str::kebab($value);
    }
}
