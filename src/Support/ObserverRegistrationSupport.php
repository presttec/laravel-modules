<?php

namespace Modules\Support;

use Illuminate\Database\Eloquent\Model;
use ReflectionClass;

final class ObserverRegistrationSupport
{
    public function registerObservers(
        ?string $modelsPath = null,
        string $modelsNamespace = 'App\\Models',
        string $observersNamespace = 'App\\Observers',
        array $excludedModels = [],
    ): void {
        $modelsPath ??= app_path('Models');

        if (! is_dir($modelsPath)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($modelsPath, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }

            $model = $this->resolveClassFromPath(
                $file->getPathname(),
                $modelsPath,
                $modelsNamespace
            );

            if (! $model || ! $this->isValidModel($model)) {
                continue;
            }

            if (in_array($model, $excludedModels, true)) {
                continue;
            }

            $shortName = class_basename($model);
            $observer = rtrim($observersNamespace, '\\')."\\{$shortName}Observer";

            if (@class_exists($observer)) {
                $model::observe($observer);
            }
        }
    }

    protected function isValidModel(mixed $model): bool
    {
        if (! is_string($model) || ! class_exists($model)) {
            return false;
        }

        $reflection = new ReflectionClass($model);

        return ! $reflection->isAbstract() && $reflection->isSubclassOf(Model::class);
    }

    protected function resolveClassFromPath(string $pathname, string $basePath, string $baseNamespace): ?string
    {
        $normalizedBase = rtrim($basePath, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
        $relativePath = ltrim(str_replace($normalizedBase, '', $pathname), DIRECTORY_SEPARATOR);

        $class = rtrim($baseNamespace, '\\').'\\'.str_replace(
            [DIRECTORY_SEPARATOR, '.php'],
            ['\\', ''],
            $relativePath
        );

        return class_exists($class) ? $class : null;
    }
}
