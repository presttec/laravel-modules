<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\Console\Commands;

use Modules\Support\ModuleManager;
use Illuminate\Console\Command;
use InvalidArgumentException;

final class ModuleShowCommand extends Command
{
    protected $signature = 'module:show {name}';

    protected $description = 'Show module details';

    private $manager;

    public function __construct(ModuleManager $manager)
    {
        parent::__construct();
        $this->manager = $manager;
    }

    public function handle()
    {
        try {
            $module = $this->manager->find($this->argument('name'));
        } catch (InvalidArgumentException $exception) {
            $this->error($exception->getMessage());

            return 1;
        }

        if ($module === null) {
            $this->error("Module '{$this->argument('name')}' was not found.");

            return 1;
        }

        $this->table(
            ['Field', 'Value'],
            array_map(
                static function ($key, $value) {
                    return [$key, is_scalar($value) ? (string) $value : ''];
                },
                array_keys($module),
                array_values($module)
            )
        );

        return 0;
    }
}
