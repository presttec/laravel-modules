<?php

namespace Tests\Unit;

use Closure;
use Illuminate\Container\Container;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Facade;
use Modules\Console\Commands\Make\MakeCommandRegistrar;
use Modules\ModuleMake\Core\Services\ModuleMakeGenerator;
use Modules\ModuleMake\Support\MakeCommandCatalog;
use PHPUnit\Framework\TestCase;

final class ModuleMakeCommandRegistrarTest extends TestCase
{
    private $container;

    private $kernel;

    private $generator;

    protected function setUp(): void
    {
        Facade::clearResolvedInstances();

        $this->kernel = new class {
            private $registrations = [];

            public function command(string $signature, Closure $callback): void
            {
                $name = strtok($signature, ' ');
                $this->registrations[$name] = [
                    'signature' => $signature,
                    'callback' => $callback,
                ];
            }

            public function registrations(): array
            {
                return $this->registrations;
            }
        };
        $this->generator = new class {
            public $calls = [];

            public function generate(string $type, string $module, ?string $name, array $options): string
            {
                $this->calls[] = [$type, $module, $name, $options];

                return 'modules/'.$module.'/generated.php';
            }
        };

        $this->container = new Container();
        $this->container->instance(Kernel::class, $this->kernel);
        $this->container->instance(ModuleMakeGenerator::class, $this->generator);
        Container::setInstance($this->container);
        Facade::setFacadeApplication($this->container);

        MakeCommandRegistrar::register();
    }

    protected function tearDown(): void
    {
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(null);
        Container::setInstance(null);
        parent::tearDown();
    }

    public function test_each_registered_module_make_command_dispatches_its_generator_type(): void
    {
        $registrations = $this->kernel->registrations();
        $types = MakeCommandCatalog::moduleMakeTypes();

        self::assertCount(count($types), $registrations);

        foreach ($types as $type) {
            $name = 'module-make:'.$type;
            self::assertArrayHasKey($name, $registrations, "Missing command {$name}.");

            $registration = $registrations[$name];
            self::assertStringContainsString('{module}', $registration['signature']);
            self::assertStringContainsString('{--force}', $registration['signature']);

            $expectsName = MakeCommandCatalog::requiresModuleMakeName($name);
            self::assertSame(
                $expectsName,
                strpos($registration['signature'], '{name?}') !== false,
                "Unexpected name argument on {$name}.",
            );

            $context = new class {
                public $messages = [];

                public function argument(string $name)
                {
                    return ['module' => 'Billing', 'name' => 'InvoiceService'][$name] ?? null;
                }

                public function options(): array
                {
                    return ['force' => true];
                }

                public function info(string $message): void
                {
                    $this->messages[] = $message;
                }

                public function error(string $message): void
                {
                    $this->messages[] = $message;
                }
            };
            $callback = Closure::bind($registration['callback'], $context, $context);
            self::assertInstanceOf(Closure::class, $callback);

            $status = $callback();

            self::assertSame(0, $status, "Command {$name} did not succeed.");
            self::assertSame(
                [$type, 'Billing', $expectsName ? 'InvoiceService' : null, ['force' => true]],
                $this->generator->calls[count($this->generator->calls) - 1],
                "Command {$name} dispatched the wrong generator arguments.",
            );
            self::assertContains(
                "Generated {$type} at modules/Billing/generated.php.",
                $context->messages,
            );
        }
    }
}
