<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\Support;

use InvalidArgumentException;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;
use Exception;
use Throwable;

final class ModuleMetadataManager
{
    private $paths;

    private $catalog;

    private $manifests;

    public function __construct(
        ModulePaths $paths,
        ModuleCatalog $catalog,
        ModuleManifestStore $manifests
    ) {
        $this->paths = $paths;
        $this->catalog = $catalog;
        $this->manifests = $manifests;
    }

    public function update($name, $newName = null, $description = null)
    {
        $module = $this->catalog->find($name);

        if ($module === null) {
            return null;
        }

        $oldName = $module['name'];
        $oldDirectory = $this->paths->moduleDirectory($oldName);
        $newName = $newName === null ? $oldName : $this->paths->normalizeName($newName);
        $newDirectory = $this->paths->moduleDirectory($newName);

        if ($newName !== $oldName && (file_exists($newDirectory) || is_link($newDirectory))) {
            throw new InvalidArgumentException("Module '{$newName}' already exists.");
        }

        $module['name'] = $newName;
        if ($description !== null) {
            $module['description'] = $this->manifests->normalizeDescription($description);
        }
        $module['updated_at'] = $this->manifests->timestamp();

        if ($newDirectory !== $oldDirectory && !rename($oldDirectory, $newDirectory)) {
            throw new RuntimeException("Unable to rename module directory '{$oldDirectory}'.");
        }

        try {
            if ($newName !== $oldName) {
                $this->renameModuleClass($newDirectory, $oldName, $newName);
            }
            $this->manifests->write($newDirectory, $module);
        } catch (Exception $exception) {
            if ($newDirectory !== $oldDirectory) {
                rename($newDirectory, $oldDirectory);
            }

            throw $exception;
        } catch (Throwable $exception) {
            if ($newDirectory !== $oldDirectory) {
                rename($newDirectory, $oldDirectory);
            }

            throw $exception;
        }

        return $module;
    }

    public function enable($name)
    {
        return $this->setEnabled($name, true);
    }

    public function disable($name)
    {
        return $this->setEnabled($name, false);
    }

    public function settings($name)
    {
        return $this->catalog->find($name);
    }

    public function updateSettings($name, array $settings)
    {
        $module = $this->catalog->find($name);
        if ($module === null) {
            return null;
        }

        $allowedSettings = [
            'description',
            'enabled',
            'icon',
            'showWeb',
            'showClient',
            'showSideBarClient',
        ];
        if (array_diff(array_keys($settings), $allowedSettings) !== []) {
            throw new InvalidArgumentException('Unsupported module settings were provided.');
        }

        $enabledChanged = false;
        foreach ($settings as $setting => $value) {
            if ($setting === 'description') {
                if ($value !== null && ! is_string($value)) {
                    throw new InvalidArgumentException('The module description must be a string or null.');
                }

                $module['description'] = $this->manifests->normalizeDescription($value);

                continue;
            }

            if ($setting === 'icon') {
                if (! is_string($value)
                    || preg_match('/^fa-(?:solid|regular|brands)(?:\s+fa-[a-z0-9-]+)+$/D', $value) !== 1) {
                    throw new InvalidArgumentException('The module icon must contain valid Font Awesome classes.');
                }

                $module['icon'] = $value;

                continue;
            }

            if (! in_array($value, [true, false, 1, 0, '1', '0'], true)) {
                throw new InvalidArgumentException("Invalid boolean value for module setting '{$setting}'.");
            }

            $normalized = in_array($value, [true, 1, '1'], true);
            if ($setting === 'enabled' && $module['enabled'] !== $normalized) {
                $enabledChanged = true;
            }
            $module[$setting] = $normalized;
        }

        $module['updated_at'] = $this->manifests->timestamp();
        $this->manifests->write($this->paths->moduleDirectory($name), $module);

        if ($enabledChanged
            && function_exists('app')
            && app()->bound('path.base')
            && Artisan::call('route:clear') !== 0) {
            throw new RuntimeException("Unable to clear route cache after changing module '{$name}' activation.");
        }

        return $module;
    }

    private function setEnabled($name, $enabled)
    {
        return $this->updateSettings($name, ['enabled' => $enabled]);
    }

    private function renameModuleClass($directory, $oldName, $newName)
    {
        $oldPath = $directory.DIRECTORY_SEPARATOR.$oldName.'.php';

        if (!is_file($oldPath)) {
            return;
        }

        $contents = file_get_contents($oldPath);

        if ($contents === false) {
            throw new RuntimeException("Unable to read module class: {$oldPath}");
        }

        $contents = str_replace(
            ['namespace Modules\\'.$oldName.';', 'class '.$oldName],
            ['namespace Modules\\'.$newName.';', 'class '.$newName],
            $contents
        );
        $newPath = $directory.DIRECTORY_SEPARATOR.$newName.'.php';

        if (file_put_contents($newPath, $contents, LOCK_EX) === false) {
            throw new RuntimeException("Unable to write module class: {$newPath}");
        }

        if (!unlink($oldPath)) {
            unlink($newPath);
            throw new RuntimeException("Unable to remove old module class: {$oldPath}");
        }
    }
}
