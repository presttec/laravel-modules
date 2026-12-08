<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\Support;

use RuntimeException;

final class ModuleCatalog
{
    private $paths;

    private $manifests;

    public function __construct(ModulePaths $paths, ModuleManifestStore $manifests)
    {
        $this->paths = $paths;
        $this->manifests = $manifests;
    }

    public function all()
    {
        $modulesPath = $this->paths->root();

        if (!is_dir($modulesPath)) {
            return [];
        }

        $manifestPaths = glob($modulesPath.DIRECTORY_SEPARATOR.'*'.DIRECTORY_SEPARATOR.'module.json');
        if ($manifestPaths === false) {
            throw new RuntimeException("Unable to read module manifests: {$modulesPath}");
        }

        $modules = [];

        foreach ($manifestPaths as $manifestPath) {
            if (!is_file($manifestPath)) {
                continue;
            }

            $modules[] = $this->manifests->read(dirname($manifestPath));
        }

        usort($modules, static function ($left, $right) {
            return strcasecmp($left['name'], $right['name']);
        });

        return $modules;
    }

    public function find($name)
    {
        $directory = $this->paths->moduleDirectory($name);

        return is_dir($directory) ? $this->manifests->read($directory) : null;
    }
}
