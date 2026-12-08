<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\Console\Commands;

use Modules\Support\ModuleManager;
use Illuminate\Console\Command;

final class ModuleListCommand extends Command
{
    protected $signature = 'module:list';

    protected $description = 'List available modules';

    private $manager;

    public function __construct(ModuleManager $manager)
    {
        parent::__construct();
        $this->manager = $manager;
    }

    public function handle()
    {
        $modules = $this->manager->all();

        if ($modules === []) {
            $this->info('No modules found.');

            return 0;
        }

        $this->table(
            ['Name', 'Version', 'Status', 'Description'],
            array_map(
                static function ($module) {
                    return [
                        $module['name'],
                        $module['version'],
                        $module['enabled'] ? 'Enabled' : 'Disabled',
                        isset($module['description']) ? $module['description'] : '',
                    ];
                },
                $modules
            )
        );

        return 0;
    }
}
