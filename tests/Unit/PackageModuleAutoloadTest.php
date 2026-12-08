<?php

namespace Tests\Unit;

use Illuminate\Config\Repository;
use Illuminate\Foundation\Application;
use Modules\Console\Commands\Make\MakeCommandRegistrar;
use Modules\ModuleMake\Core\Services\ModuleMakeGenerator;
use Modules\ModuleMake\Providers\ServiceProvider as ModuleMakeServiceProvider;
use Modules\ModulesServiceProvider;
use Modules\Support\ModuleManager;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class PackageModuleAutoloadTest extends TestCase
{
    public function test_both_package_roots_resolve_through_psr4(): void
    {
        $packageRoot = dirname(__DIR__, 2);
        $expectedFiles = [
            ModulesServiceProvider::class => 'src/ModuleManager/ModulesServiceProvider.php',
            MakeCommandRegistrar::class => 'src/ModuleManager/Console/Commands/Make/MakeCommandRegistrar.php',
            ModuleManager::class => 'src/ModuleManager/Support/ModuleManager.php',
            ModuleMakeServiceProvider::class => 'src/ModuleMake/Providers/ServiceProvider.php',
            ModuleMakeGenerator::class => 'src/ModuleMake/Core/Services/ModuleMakeGenerator.php',
        ];

        foreach ($expectedFiles as $class => $relativePath) {
            $actualPath = (new ReflectionClass($class))->getFileName();

            self::assertSame(
                realpath($packageRoot.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relativePath)),
                realpath($actualPath),
                "Unexpected PSR-4 file for {$class}.",
            );
        }
    }

    public function test_core_provider_registers_module_make_provider(): void
    {
        $application = new Application(dirname(__DIR__, 2));
        $application->instance('config', new Repository());
        $application->register(ModulesServiceProvider::class);

        self::assertInstanceOf(
            ModuleMakeServiceProvider::class,
            $application->getProvider(ModuleMakeServiceProvider::class),
        );
    }
}
