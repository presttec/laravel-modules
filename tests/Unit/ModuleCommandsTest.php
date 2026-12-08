<?php

namespace Tests\Unit;

use Illuminate\Console\Command;
use Illuminate\Container\Container;
use Illuminate\Foundation\Application;
use Modules\Console\Commands\ModuleCreateCommand;
use Modules\Console\Commands\ModuleDeleteCommand;
use Modules\Console\Commands\ModuleDisableCommand;
use Modules\Console\Commands\ModuleEnableCommand;
use Modules\Console\Commands\ModuleListCommand;
use Modules\Console\Commands\ModuleShowCommand;
use Modules\Console\Commands\ModuleUpdateCommand;
use Modules\Support\ModuleManager;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionProperty;
use Symfony\Component\Console\Tester\CommandTester;

final class ModuleCommandsTest extends TestCase
{
    protected function tearDown(): void
    {
        Container::setInstance(null);
        parent::tearDown();
    }

    public function test_module_create_command_delegates_and_reports_success(): void
    {
        $manager = $this->managerDouble([
            'create' => ['name' => 'Billing'],
        ]);
        $tester = $this->execute(
            new ModuleCreateCommand($this->managerPlaceholder()),
            $manager,
            ['name' => 'Billing', '--description' => 'Billing module'],
        );

        self::assertSame(0, $tester->getStatusCode());
        self::assertStringContainsString("Module 'Billing' created with route files.", $tester->getDisplay());
        self::assertSame([['create', ['Billing', 'Billing module']]], $manager->calls);
    }

    public function test_module_delete_command_deletes_a_confirmed_module(): void
    {
        $manager = $this->managerDouble([
            'find' => ['name' => 'Billing'],
            'delete' => true,
        ]);
        $tester = $this->execute(
            new ModuleDeleteCommand($this->managerPlaceholder()),
            $manager,
            ['name' => 'Billing', '--force' => true],
        );

        self::assertSame(0, $tester->getStatusCode());
        self::assertStringContainsString("Module 'Billing' deleted.", $tester->getDisplay());
        self::assertSame([
            ['find', ['Billing']],
            ['delete', ['Billing']],
        ], $manager->calls);
    }

    public function test_module_disable_command_disables_a_module(): void
    {
        $manager = $this->managerDouble([
            'disable' => ['name' => 'Billing'],
        ]);
        $tester = $this->execute(
            new ModuleDisableCommand($this->managerPlaceholder()),
            $manager,
            ['name' => 'Billing'],
        );

        self::assertSame(0, $tester->getStatusCode());
        self::assertStringContainsString("Module 'Billing' disabled.", $tester->getDisplay());
        self::assertSame([['disable', ['Billing']]], $manager->calls);
    }

    public function test_module_enable_command_enables_a_module(): void
    {
        $manager = $this->managerDouble([
            'enable' => ['name' => 'Billing'],
        ]);
        $tester = $this->execute(
            new ModuleEnableCommand($this->managerPlaceholder()),
            $manager,
            ['name' => 'Billing'],
        );

        self::assertSame(0, $tester->getStatusCode());
        self::assertStringContainsString("Module 'Billing' enabled.", $tester->getDisplay());
        self::assertSame([['enable', ['Billing']]], $manager->calls);
    }

    public function test_module_list_command_displays_available_modules(): void
    {
        $manager = $this->managerDouble([
            'all' => [[
                'name' => 'Billing',
                'version' => '1.2.3',
                'enabled' => true,
                'description' => 'Billing module',
            ]],
        ]);
        $tester = $this->execute(
            new ModuleListCommand($this->managerPlaceholder()),
            $manager,
            [],
        );

        self::assertSame(0, $tester->getStatusCode());
        self::assertStringContainsString('Billing', $tester->getDisplay());
        self::assertStringContainsString('Enabled', $tester->getDisplay());
        self::assertSame([['all', []]], $manager->calls);
    }

    public function test_module_show_command_displays_module_details(): void
    {
        $manager = $this->managerDouble([
            'find' => ['name' => 'Billing', 'version' => '1.2.3'],
        ]);
        $tester = $this->execute(
            new ModuleShowCommand($this->managerPlaceholder()),
            $manager,
            ['name' => 'Billing'],
        );

        self::assertSame(0, $tester->getStatusCode());
        self::assertStringContainsString('Billing', $tester->getDisplay());
        self::assertStringContainsString('1.2.3', $tester->getDisplay());
        self::assertSame([['find', ['Billing']]], $manager->calls);
    }

    public function test_module_update_command_passes_metadata_options(): void
    {
        $manager = $this->managerDouble([
            'update' => ['name' => 'BillingV2'],
        ]);
        $tester = $this->execute(
            new ModuleUpdateCommand($this->managerPlaceholder()),
            $manager,
            [
                'name' => 'Billing',
                '--new-name' => 'BillingV2',
                '--description' => 'Updated billing module',
            ],
        );

        self::assertSame(0, $tester->getStatusCode());
        self::assertStringContainsString("Module 'BillingV2' updated.", $tester->getDisplay());
        self::assertSame([
            ['update', ['Billing', 'BillingV2', 'Updated billing module']],
        ], $manager->calls);
    }

    private function execute(Command $command, object $manager, array $arguments): CommandTester
    {
        $managerProperty = new ReflectionProperty($command, 'manager');
        $managerProperty->setAccessible(true);
        $managerProperty->setValue($command, $manager);
        $application = new Application(dirname(__DIR__, 2));
        $application->instance('env', 'testing');
        $command->setLaravel($application);

        $tester = new CommandTester($command);
        $tester->execute($arguments);

        return $tester;
    }

    private function managerPlaceholder(): ModuleManager
    {
        return (new ReflectionClass(ModuleManager::class))->newInstanceWithoutConstructor();
    }

    private function managerDouble(array $responses): object
    {
        return new class($responses) {
            public $calls = [];

            private $responses;

            public function __construct(array $responses)
            {
                $this->responses = $responses;
            }

            public function __call(string $method, array $arguments)
            {
                $this->calls[] = [$method, $arguments];

                if (! array_key_exists($method, $this->responses)) {
                    throw new \BadMethodCallException("Unexpected manager call: {$method}");
                }

                return $this->responses[$method];
            }
        };
    }
}
