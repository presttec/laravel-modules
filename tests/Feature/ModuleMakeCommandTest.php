<?php


namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Modules\ModuleMake\Support\MakeCommandCatalog;
use Tests\TestCase;

class ModuleMakeCommandTest extends TestCase
{
    public function test_table_generators_are_available_only_as_native_make_commands(): void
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

            foreach (['admin', 'api'] as $area) {
                $this->assertNotNull(
                    $routes->getByName("modules.make.{$area}.commands.make-{$type}"),
                );
                $this->assertNull(
                    $routes->getByName("modules.make.{$area}.commands.module-make-{$type}"),
                );
            }
        }
    }
}
