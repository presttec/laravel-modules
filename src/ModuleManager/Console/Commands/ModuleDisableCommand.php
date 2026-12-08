<?php

namespace Modules\Console\Commands;

use Modules\Support\ModuleManager;
use Illuminate\Console\Command;
use InvalidArgumentException;

final class ModuleDisableCommand extends Command
{
    protected $signature = 'module:disable {name}';

    protected $description = 'Disable a module';

    private $manager;

    public function __construct(ModuleManager $manager)
    {
        parent::__construct();
        $this->manager = $manager;
    }

    public function handle()
    {
        try {
            $module = $this->manager->disable($this->argument('name'));
        } catch (InvalidArgumentException $exception) {
            $this->error($exception->getMessage());

            return 1;
        }

        if ($module === null) {
            $this->error("Module '{$this->argument('name')}' was not found.");

            return 1;
        }

        $this->info("Module '{$module['name']}' disabled.");

        return 0;
    }
}
