<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\Support;

use InvalidArgumentException;
use RuntimeException;

final class ModuleManifestStore
{
    public function read($directory)
    {
        $path = $directory.DIRECTORY_SEPARATOR.'module.json';
        $contents = file_get_contents($path);

        if ($contents === false) {
            throw new RuntimeException("Unable to read module manifest: {$path}");
        }

        $manifest = json_decode($contents, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException(
                "Invalid module manifest: {$path}. ".json_last_error_msg()
            );
        }

        if (!is_array($manifest) || !isset($manifest['name'], $manifest['version'])) {
            throw new RuntimeException("Module manifest is missing required fields: {$path}");
        }

        $manifest['enabled'] = isset($manifest['enabled']) ? $manifest['enabled'] : true;
        $booleanDefaults = [
            'showWeb' => true,
            'showClient' => true,
            'showSideBarClient' => true,
            'crudEnabled' => false,
        ];
        foreach ($booleanDefaults as $flag => $default) {
            $rawValue = isset($manifest[$flag]) ? $manifest[$flag] : $default;
            if (is_bool($rawValue)) {
                $value = $rawValue;
            } elseif (in_array($rawValue, [0, 1, '0', '1'], true)) {
                $value = (bool) $rawValue;
            } elseif (is_string($rawValue) && in_array(strtolower($rawValue), ['true', 'false'], true)) {
                $value = strtolower($rawValue) === 'true';
            } else {
                throw new RuntimeException("Invalid {$flag} value in module manifest: {$path}");
            }

            $manifest[$flag] = $value;
        }

        $icon = isset($manifest['icon']) ? $manifest['icon'] : 'fa-solid fa-cube';
        if (!is_string($icon) || preg_match('/^fa-(?:solid|regular|brands)(?:\s+fa-[a-z0-9-]+)+$/D', $icon) !== 1) {
            throw new RuntimeException("Invalid icon value in module manifest: {$path}");
        }
        $manifest['icon'] = $icon;

        return $manifest;
    }

    public function write($directory, array $manifest)
    {
        $path = $directory.DIRECTORY_SEPARATOR.'module.json';
        $contents = json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        if ($contents === false) {
            throw new RuntimeException(
                "Unable to encode module manifest: {$path}. ".json_last_error_msg()
            );
        }
        $contents .= PHP_EOL;
        $temporaryPath = $path.'.tmp';

        if (file_put_contents($temporaryPath, $contents, LOCK_EX) === false) {
            throw new RuntimeException("Unable to write module manifest: {$path}");
        }

        if (!rename($temporaryPath, $path)) {
            unlink($temporaryPath);
            throw new RuntimeException("Unable to replace module manifest: {$path}");
        }
    }

    public function normalizeDescription($description)
    {
        if ($description !== null && mb_strlen($description) > 2000) {
            throw new InvalidArgumentException('Module descriptions cannot exceed 2000 characters.');
        }

        return $description === '' ? null : $description;
    }

    public function timestamp()
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d\TH:i:s.u\Z');
    }
}
