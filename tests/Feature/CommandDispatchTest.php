<?php


namespace Modules\ModuleMake\Tests;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Modules\ModuleMake\Core\Jobs\RunMakeCommand;
use Modules\ModuleMake\Make;
use Modules\ModuleMake\Core\Services\MakeCommandService;
use Modules\ModuleMake\Support\MakeCommandCatalog;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

class CommandDispatchTest extends TestCase
{
    #[Test]
    public function every_allowlisted_command_has_admin_and_api_dispatch_routes(): void
    {
        $this->withoutMiddleware();
        Queue::fake();

        foreach (MakeCommandCatalog::commands() as $command) {
            $slug = MakeCommandCatalog::slug($command);
            $arguments = $this->validArguments($command);

            $this->postJson(
                route('modules.make.api.commands.'.$slug),
                ['arguments' => $arguments],
            )->assertAccepted();

            $this->post(
                route('modules.make.admin.commands.'.$slug),
                ['_token' => 'test-token', 'arguments' => $arguments],
            )->assertRedirect(route('modules.make.admin.index'));
        }

        Queue::assertPushed(RunMakeCommand::class, count(MakeCommandCatalog::commands()) * 2);
    }

    #[Test]
    public function api_command_catalog_is_admin_protected(): void
    {
        $this->getJson('/api/make')->assertUnauthorized();
        $this->postJson('/api/make/commands/make-class', [
            'arguments' => ['name' => 'ExampleClass'],
        ])->assertUnauthorized();

        $middleware = Route::getRoutes()
            ->getByName('modules.make.api.commands.make-class')
            ->gatherMiddleware();
        $this->assertContains('admin', $middleware);
        $this->assertContains('throttle:10,1', $middleware);
    }

    #[Test]
    public function api_command_dispatch_rejects_artisan_options(): void
    {
        $this->withoutMiddleware();
        Queue::fake();

        $this->postJson('/api/make/commands/make-class', [
            'arguments' => ['name' => 'ExampleClass'],
            'options' => ['force' => true],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('options');

        Queue::assertNothingPushed();
    }

    #[Test]
    public function admin_page_and_api_catalog_list_every_command(): void
    {
        $this->withoutMiddleware();
        $this->actingAs(User::factory()->create());

        $this->get(route('modules.make.admin.index'))
            ->assertOk()
            ->assertViewHas('commands', fn (array $commands): bool => count($commands) === count(MakeCommandCatalog::commands()));

        $this->getJson('/api/make')
            ->assertOk()
            ->assertJsonCount(count(MakeCommandCatalog::commands()), 'data');
    }

    #[Test]
    public function module_settings_use_the_facade_and_have_a_dedicated_admin_route(): void
    {
        $route = Route::getRoutes()->getByName('modules.make.admin.settings.index');
        $this->assertNotNull($route);
        $this->assertContains('admin', $route->gatherMiddleware());
        $this->assertSame(
            'Modules\\ModuleMake\\Core\\Http\\Controllers\\Admin\\SettingController@index',
            $route->getActionName(),
        );

        $module = app(Make::class);
        $settings = $module->moduleSettings();
        $this->assertSame('ModuleMake', $settings['name']);
    }

    #[Test]
    public function dispatch_rejects_unallowlisted_commands_and_unsafe_arguments(): void
    {
        Queue::fake();
        $service = app(MakeCommandService::class);

        try {
            $service->queueCommand('module-make:delete', ['module' => 'ModuleMake', 'name' => 'Demo']);
            $this->fail('Unallowlisted commands must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('command', $exception->errors());
        }

        try {
            $service->queueCommand('make:class', ['name' => '../outside']);
            $this->fail('Path traversal arguments must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('arguments.name', $exception->errors());
        }

        Queue::assertNothingPushed();
    }

    #[Test]
    public function queued_job_calls_only_the_allowlisted_artisan_command(): void
    {
        $registered = Artisan::all();
        Artisan::shouldReceive('all')->once()->andReturn($registered);
        Artisan::shouldReceive('call')
            ->once()
            ->with('make:class', ['name' => 'QueuedClass'])
            ->andReturn(0);

        $job = new RunMakeCommand('make:class', ['name' => 'QueuedClass'], 'job-id');
        $job->handle(app(MakeCommandService::class));

        $this->assertSame('job-id', $job->jobId);
    }

    #[Test]
    public function queued_job_surfaces_artisan_failures(): void
    {
        $registered = Artisan::all();
        Artisan::shouldReceive('all')->once()->andReturn($registered);
        Artisan::shouldReceive('call')
            ->once()
            ->with('make:class', ['name' => 'QueuedClass'])
            ->andReturn(1);
        Artisan::shouldReceive('output')->once()->andReturn('Generation failed.');

        $this->expectException(RuntimeException::class);

        (new RunMakeCommand('make:class', ['name' => 'QueuedClass'], 'job-id'))
            ->handle(app(MakeCommandService::class));
    }

    /**
     * @return array<string, string>
     */
    private function validArguments(string $command): array
    {
        $definition = Artisan::all()[$command]->getDefinition();
        $arguments = [];

        foreach ($definition->getArguments() as $name => $argument) {
            if ($name === 'command') {
                continue;
            }

            if ($argument->isRequired()) {
                $arguments[$name] = $name === 'module' ? 'ModuleMake' : 'ExampleName';
            }
        }

        if (MakeCommandCatalog::isModuleMake($command)) {
            $arguments['module'] = 'ModuleMake';

            if (MakeCommandCatalog::requiresModuleMakeName($command)) {
                $arguments['name'] = 'ExampleName';
            }
        }

        return $arguments;
    }
}
