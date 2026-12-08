<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\Support;

use InvalidArgumentException;
use RuntimeException;

final class ModulePaths
{
    private $modulesPath;

    public function __construct($modulesPath = null)
    {
        if ($modulesPath === null) {
            $projectPath = function_exists('base_path') && app()->bound('path.base')
                ? base_path()
                : dirname(dirname(__DIR__));
            $modulesPath = $projectPath.DIRECTORY_SEPARATOR.'modules';
        }

        $this->modulesPath = $modulesPath;
    }

    public function root()
    {
        return $this->modulesPath;
    }

    public function moduleDirectory($name)
    {
        return $this->modulesPath.DIRECTORY_SEPARATOR.$this->normalizeName($name);
    }

    public function normalizeName($name)
    {
        $name = trim($name);

        if ($name === '' || !preg_match('/^[A-Za-z][A-Za-z0-9_-]{0,79}$/D', $name)) {
            throw new InvalidArgumentException(
                'Module names must start with a letter and contain only letters, numbers, hyphens, or underscores.'
            );
        }

        $parts = preg_split('/[-_]+/', $name);

        return implode('', array_map(static function ($part) {
            return ucfirst($part);
        }, $parts));
    }

    public function ensureRoot()
    {
        if (!is_dir($this->modulesPath)
            && !mkdir($this->modulesPath, 0755, true)
            && !is_dir($this->modulesPath)) {
            throw new RuntimeException("Unable to create modules directory: {$this->modulesPath}");
        }

        if (is_link($this->modulesPath)) {
            throw new RuntimeException('The modules directory cannot be a symbolic link.');
        }
    }
}
