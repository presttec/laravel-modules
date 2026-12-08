<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\Support;

use Modules\Support\ModuleCatalog;
use Modules\Support\ModuleDirectoryCleaner;
use Modules\Support\ModuleMetadataManager;
use Modules\Support\ModulePaths;
use Modules\Support\ModuleScaffolder;
use InvalidArgumentException;

final class ModuleManager
{
    private $paths;

    private $catalog;

    private $scaffolder;

    private $metadata;

    private $directoryCleaner;

    public function __construct(
        ModulePaths $paths,
        ModuleCatalog $catalog,
        ModuleScaffolder $scaffolder,
        ModuleMetadataManager $metadata,
        ModuleDirectoryCleaner $directoryCleaner
    ) {
        $this->paths = $paths;
        $this->catalog = $catalog;
        $this->scaffolder = $scaffolder;
        $this->metadata = $metadata;
        $this->directoryCleaner = $directoryCleaner;
    }

    public function all()
    {
        return $this->catalog->all();
    }

    public function find($name)
    {
        return $this->catalog->find($name);
    }

    public function create($name, $description = null)
    {
        $name = $this->paths->normalizeName($name);
        $this->paths->ensureRoot();
        $directory = $this->paths->moduleDirectory($name);

        if (file_exists($directory) || is_link($directory)) {
            throw new InvalidArgumentException("Module '{$name}' already exists.");
        }

        return $this->scaffolder->create($name, $description);
    }

    public function update($name, $newName = null, $description = null)
    {
        return $this->metadata->update($name, $newName, $description);
    }

    public function enable($name)
    {
        return $this->metadata->enable($name);
    }

    public function disable($name)
    {
        return $this->metadata->disable($name);
    }

    public function settings($name)
    {
        return $this->metadata->settings($name);
    }

    public function updateSettings($name, array $settings)
    {
        return $this->metadata->updateSettings($name, $settings);
    }

    public function delete($name)
    {
        $directory = $this->paths->moduleDirectory($name);

        if (!is_dir($directory) || is_link($directory)) {
            return false;
        }

        $this->directoryCleaner->remove($directory);

        return true;
    }
}
