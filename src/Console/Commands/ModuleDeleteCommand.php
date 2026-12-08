<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\Console\Commands;

use Modules\Support\ModuleManager;
use Illuminate\Console\Command;
use InvalidArgumentException;

final class ModuleDeleteCommand extends Command
{
    protected $signature = 'module:delete {name} {--force}';

    protected $description = 'Delete a module and all of its files';

    private $manager;

    public function __construct(ModuleManager $manager)
    {
        parent::__construct();
        $this->manager = $manager;
    }

    public function handle()
    {
        $name = $this->argument('name');

        try {
            $module = $this->manager->find($name);
        } catch (InvalidArgumentException $exception) {
            $this->error($exception->getMessage());

            return 1;
        }

        if ($module === null) {
            $this->error("Module '{$name}' was not found.");

            return 1;
        }

        if (!$this->option('force') && !$this->confirm("Permanently delete module '{$module['name']}' and all its files?")) {
            $this->info('Deletion cancelled.');

            return 0;
        }

        if (!$this->manager->delete($name)) {
            $this->error("Module '{$name}' could not be deleted.");

            return 1;
        }

        $this->info("Module '{$module['name']}' deleted.");

        return 0;
    }
}
