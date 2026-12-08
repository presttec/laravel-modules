<?php

namespace Modules\Console\Commands\Make;

use Illuminate\Support\Facades\Artisan;

final class MakeCommandRegistrar
{
    public static function register()
    {
        
        $generatorClass = 'Modules\\ModuleMake\\Core\\Services\\ModuleMakeGenerator';
        $catalogClass = 'Modules\\ModuleMake\\Support\\MakeCommandCatalog';

        if (! class_exists($generatorClass) || ! class_exists($catalogClass)) {
            return;
        }

        $moduleMakeOptions = [
            'cast' => ['inbound'],
            'controller' => ['api', 'invokable', 'model=', 'resource', 'singleton'],
            'enum' => ['backed='],
            'factory' => ['model='],
            'job' => ['queued'],
            'listener' => ['queued'],
            'mail' => ['markdown'],
            'migration' => ['create=', 'table='],
            'model' => ['factory', 'pivot', 'table='],
            'notification' => ['markdown'],
            'observer' => ['model='],
            'policy' => ['model='],
            'resource' => ['collection'],
            'rule' => ['implicit'],
            'test' => ['unit'],
            'view' => ['extension=blade.php'],
        ];

        $types = call_user_func([$catalogClass, 'moduleMakeTypes']);

        foreach ($types as $type) {
            $hasName = substr($type, -6) !== '-table' && $type !== 'cache-table';
            $signature = 'module-make:'.$type.' {module}';

            if ($hasName) {
                $signature .= ' {name?}';
            }

            $signature .= ' {--force}';

            $options = isset($moduleMakeOptions[$type]) ? $moduleMakeOptions[$type] : [];

            foreach ($options as $option) {
                $signature .= ' {--'.$option.'}';
            }

            $command = Artisan::command($signature, function () use (
                $type,
                $hasName,
                $generatorClass
            ) {
                try {
                    $path = app($generatorClass)->generate(
                        $type,
                        $this->argument('module'),
                        $hasName ? $this->argument('name') : null,
                        $this->options()
                    );
                } catch (\InvalidArgumentException $exception) {
                    $this->error($exception->getMessage());

                    return 1;
                } catch (\RuntimeException $exception) {
                    $this->error($exception->getMessage());

                    return 1;
                }

                $this->info("Generated {$type} at {$path}.");

                return 0;
            });

            if (is_object($command) && method_exists($command, 'purpose')) {
                $command->purpose("Generate {$type} files inside a module using Laravel stubs");
            }
        }
    }
}
