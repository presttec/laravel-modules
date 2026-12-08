<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Modules\CustomMake\Support\MakeCommandCatalog;
use Tests\TestCase;

class CustomMakeCommandTest extends TestCase
{
    public function test_every_supported_make_command_has_a_module_make_counterpart(): void
    {
        $commands = Artisan::all();

        foreach (MakeCommandCatalog::commands() as $name) {
            if (str_starts_with($name, 'make:')) {
                $this->assertArrayHasKey('module-make:'.substr($name, strlen('make:')), $commands);
            }
        }
    }
}
