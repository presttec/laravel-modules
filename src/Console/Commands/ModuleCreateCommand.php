<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\Console\Commands;

use Modules\Support\ModuleManager;
use Illuminate\Console\Command;
use InvalidArgumentException;

final class ModuleCreateCommand extends Command
{
    protected $signature = 'module:create {name} {--description=}';

    protected $description = 'Create a module scaffold without adding a name prefix';

    private $manager;

    public function __construct(ModuleManager $manager)
    {
        parent::__construct();
        $this->manager = $manager;
    }

    public function handle()
    {
        try {
            $module = $this->manager->create(
                $this->argument('name'),
                $this->option('description')
            );
        } catch (InvalidArgumentException $exception) {
            $this->error($exception->getMessage());

            return 1;
        }

        $this->info("Module '{$module['name']}' created with route files.");

        return 0;
    }
}
