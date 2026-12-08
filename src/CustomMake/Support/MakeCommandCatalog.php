<?php

// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\CustomMake\Support;

use Illuminate\Support\Str;

final class MakeCommandCatalog
{
    private const TYPES = [
        'cache-table',
        'cast',
        'channel',
        'class',
        'command',
        'component',
        'controller',
        'enum',
        'event',
        'exception',
        'factory',
        'interface',
        'job',
        'job-middleware',
        'listener',
        'mail',
        'middleware',
        'migration',
        'model',
        'notification',
        'notifications-table',
        'observer',
        'policy',
        'provider',
        'queue-batches-table',
        'queue-failed-table',
        'queue-table',
        'request',
        'resource',
        'rule',
        'scope',
        'seeder',
        'service',
        'session-table',
        'test',
        'trait',
        'view',
    ];

    /**
     * @return list<string>
     */
    public static function customMakeTypes(): array
    {
        return self::TYPES;
    }

    /**
     * @return list<string>
     */
    public static function commands(): array
    {
        return [
            ...array_map(static fn (string $type): string => 'make:'.$type, self::TYPES),
            ...array_map(static fn (string $type): string => 'module-make:'.$type, self::TYPES),
        ];
    }

    public static function isAllowed(string $command): bool
    {
        return in_array($command, self::commands(), true);
    }

    public static function isCustomMake(string $command): bool
    {
        return str_starts_with($command, 'module-make:');
    }

    public static function type(string $command): string
    {
        return substr($command, strpos($command, ':') + 1);
    }

    public static function slug(string $command): string
    {
        return Str::slug(str_replace(':', ' ', $command));
    }

    public static function controllerClass(string $command, string $area): string
    {
        $family = self::isCustomMake($command) ? 'CustomMake' : 'Make';
        $type = Str::studly(str_replace('-', ' ', self::type($command)));

        return "Modules\\CustomMake\\Core\\Http\\Controllers\\{$area}\\{$family}{$type}{$area}Controller";
    }

    public static function requestClass(string $command, string $area): string
    {
        $family = self::isCustomMake($command) ? 'CustomMake' : 'Make';
        $type = Str::studly(str_replace('-', ' ', self::type($command)));

        return "Modules\\CustomMake\\Core\\Http\\Requests\\{$area}\\{$area}{$family}{$type}Request";
    }

    public static function docsClass(string $command): string
    {
        $family = self::isCustomMake($command) ? 'CustomMake' : 'Make';
        $type = Str::studly(str_replace('-', ' ', self::type($command)));

        return "Modules\\CustomMake\\Docs\\{$family}{$type}ApiOpenApi";
    }

    public static function requiresCustomMakeName(string $command): bool
    {
        return self::isCustomMake($command) && ! str_ends_with($command, '-table');
    }
}
