<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


namespace Modules\ModuleMake\Core\Services;

use RuntimeException;
use Modules\Support\ModuleManager;

final class ModuleSettingsService
{
    private const MODULE_NAME = 'ModuleMake';

    public function __construct(private readonly ModuleManager $modules) {}

    /**
     * @return array<string, mixed>
     */
    public function settings(): array
    {
        $settings = $this->modules->settings(self::MODULE_NAME);
        if ($settings === null) {
            throw new RuntimeException('ModuleMake module manifest was not found.');
        }

        return $settings;
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public function update(array $settings): array
    {
        $updated = $this->modules->updateSettings(self::MODULE_NAME, $settings);
        if ($updated === null) {
            throw new RuntimeException('ModuleMake module manifest was not found.');
        }

        return $updated;
    }
}
