<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\Console\Commands;

use Modules\Support\ModuleManager;
use Illuminate\Console\Command;
use InvalidArgumentException;

final class ModuleUpdateCommand extends Command
{
    protected $signature = 'module:update {name} {--new-name=} {--description=}';

    protected $description = 'Update module metadata or rename its directory';

    private $manager;

    public function __construct(ModuleManager $manager)
    {
        parent::__construct();
        $this->manager = $manager;
    }

    public function handle()
    {
        $newName = $this->option('new-name');
        $description = $this->option('description');

        if ($newName === null && $description === null) {
            $this->error('Provide --new-name or --description.');

            return 1;
        }

        try {
            $module = $this->manager->update(
                $this->argument('name'),
                $newName,
                $description
            );
        } catch (InvalidArgumentException $exception) {
            $this->error($exception->getMessage());

            return 1;
        }

        if ($module === null) {
            $this->error("Module '{$this->argument('name')}' was not found.");

            return 1;
        }

        $this->info("Module '{$module['name']}' updated.");

        return 0;
    }
}
