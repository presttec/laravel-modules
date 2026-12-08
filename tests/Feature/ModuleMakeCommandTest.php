<?php


namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Modules\ModuleMake\Support\MakeCommandCatalog;
use Tests\TestCase;

class ModuleMakeCommandTest extends TestCase
{
    public function test_table_commands_remain_native_but_are_not_exposed_by_module_make_routes(): void
    {
        $commands = Artisan::all();
        $routes = $this->app['router']->getRoutes();

        foreach (MakeCommandCatalog::moduleMakeTypes() as $type) {
            $this->assertArrayHasKey('make:'.$type, $commands);
            $this->assertArrayHasKey('module-make:'.$type, $commands);
        }

        foreach ([
            'cache-table',
            'notifications-table',
            'queue-batches-table',
            'queue-failed-table',
            'queue-table',
            'session-table',
        ] as $type) {
            $this->assertArrayHasKey('make:'.$type, $commands);
            $this->assertArrayNotHasKey('module-make:'.$type, $commands);
            $this->assertNotContains('make:'.$type, MakeCommandCatalog::commands());

            foreach (['admin', 'api'] as $area) {
                $this->assertNull(
                    $routes->getByName("modules.make.{$area}.commands.module-make-{$type}"),
                );
                $this->assertNull(
                    $routes->getByName("modules.make.{$area}.commands.make-{$type}"),
                );
            }
        }
    }
}
