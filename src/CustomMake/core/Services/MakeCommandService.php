<?php

// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,
// IA: a logica da command fica fora da command, em uma classe de suporte

namespace Modules\CustomMake\Core\Services;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Modules\CustomMake\Core\Jobs\RunMakeCommand;
use Modules\CustomMake\Support\MakeCommandCatalog;
use RuntimeException;

final class MakeCommandService
{
    private const VALUE_PATTERN = '/^[A-Za-z_][A-Za-z0-9_-]*(?:(?:[.\/\\\\])[A-Za-z_][A-Za-z0-9_-]*)*$/D';

    public function __construct(
        private readonly CustomMakeGenerator $customMakeGenerator,
    ) {}

    /**
     * @return list<array{command: string, slug: string, arguments: list<array{name: string, required: bool}>}>
     */
    public function commandList(): array
    {
        $registered = Artisan::all();

        return array_map(function (string $command) use ($registered): array {
            $artisanCommand = $registered[$command] ?? null;

            if ($artisanCommand === null) {
                throw new RuntimeException("Generator command '{$command}' is not registered.");
            }

            $arguments = [];
            foreach ($artisanCommand->getDefinition()->getArguments() as $name => $argument) {
                if ($name === 'command') {
                    continue;
                }

                $required = $argument->isRequired();
                if (MakeCommandCatalog::isCustomMake($command)) {
                    $required = $name === 'module'
                        || ($name === 'name' && MakeCommandCatalog::requiresCustomMakeName($command));
                }

                $arguments[] = ['name' => $name, 'required' => $required];
            }

            return [
                'command' => $command,
                'slug' => MakeCommandCatalog::slug($command),
                'arguments' => $arguments,
            ];
        }, MakeCommandCatalog::commands());
    }

    /**
     * @param  array<string, mixed>  $arguments
     */
    public function queueCommand(string $command, array $arguments): string
    {
        $this->validateCommandArguments($command, $arguments);

        $jobId = (string) Str::uuid();
        RunMakeCommand::dispatch($command, $arguments, $jobId);

        return $jobId;
    }

    /**
     * @param  array<string, mixed>  $arguments
     */
    public function executeCommand(string $command, array $arguments): void
    {
        $this->validateCommandArguments($command, $arguments);

        $exitCode = Artisan::call($command, $arguments);
        if ($exitCode !== Command::SUCCESS) {
            $output = trim(Artisan::output());
            throw new RuntimeException(
                "Generator command '{$command}' failed with exit code {$exitCode}."
                .($output === '' ? '' : " {$output}"),
            );
        }
    }

    /**
     * @param  array<string, mixed>  $arguments
     */
    public function validateCommand(string $command, array $arguments): void
    {
        $this->validateCommandArguments($command, $arguments);
    }

    /**
     * @param  array<string, mixed>  $arguments
     */
    private function validateCommandArguments(string $command, array $arguments): void
    {
        if (! MakeCommandCatalog::isAllowed($command)) {
            throw ValidationException::withMessages([
                'command' => ['The requested generator command is not allowed.'],
            ]);
        }

        $artisanCommand = Artisan::all()[$command] ?? null;
        if ($artisanCommand === null) {
            throw new RuntimeException("Generator command '{$command}' is not registered.");
        }

        $definition = $artisanCommand->getDefinition();
        $errors = [];

        if ($arguments !== [] && array_is_list($arguments)) {
            $errors['arguments'][] = 'Arguments must be an object keyed by command argument name.';
        }

        foreach ($arguments as $name => $value) {
            if (! is_string($name) || $name === 'command' || ! $definition->hasArgument($name)) {
                $errors['arguments'][] = 'One or more argument names are not allowed.';

                continue;
            }

            if (! is_string($value) || $value === '' || strlen($value) > 128) {
                $errors["arguments.{$name}"][] = 'Each argument must be a non-empty string of at most 128 characters.';

                continue;
            }

            if ($name === 'module' && MakeCommandCatalog::isCustomMake($command)) {
                if (! preg_match('/^[A-Za-z][A-Za-z0-9_-]*$/D', $value)) {
                    $errors["arguments.{$name}"][] = 'The module name is invalid.';

                    continue;
                }

                try {
                    $this->customMakeGenerator->assertModuleExists($value);
                } catch (InvalidArgumentException $exception) {
                    $errors["arguments.{$name}"][] = $exception->getMessage();
                }

                continue;
            }

            if (! preg_match(self::VALUE_PATTERN, $value)) {
                $errors["arguments.{$name}"][] = 'The argument contains unsupported characters.';
            }
        }

        foreach ($definition->getArguments() as $name => $argument) {
            if ($name === 'command') {
                continue;
            }

            $required = $argument->isRequired();
            if (MakeCommandCatalog::isCustomMake($command)) {
                $required = $name === 'module'
                    || ($name === 'name' && MakeCommandCatalog::requiresCustomMakeName($command));
            }

            if ($required && (! isset($arguments[$name]) || $arguments[$name] === '')) {
                $errors["arguments.{$name}"][] = 'This command argument is required.';
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }
}
