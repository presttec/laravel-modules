<?php

// IA: Esta classe e a fachada tipada do modulo; injete aqui todas as Services e exponha metodos que deleguem a elas.
// IA: Controllers devem injetar esta classe e chamar seus metodos de fachada, nunca injetar ou chamar Services diretamente.
// IA: Ao adicionar uma Service, atualize as injecoes e os metodos desta fachada.
// IA: Observer, Commands e Seeders devem ser declarados no Provider do modulo.
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\CustomMake;

use Modules\CustomMake\Core\Services\CustomMakeGenerator;
use Modules\CustomMake\Core\Services\MakeCommandService;
use Modules\CustomMake\Core\Services\ModuleSettingsService;

class Make
{
    public function __construct(
        private readonly CustomMakeGenerator $customMakeGe,
        private readonly MakeCommandService $makeCommandService,
        private readonly ModuleSettingsService $moduleSettingsService,
    ) {}

    public function customMakeGeGenerate(
        string $type,
        string $module,
        ?string $name,
        array $options = [],
    ): string {
        return $this->customMakeGe->generate($type, $module, $name, $options);
    }

    /**
     * @return list<array{command: string, slug: string, arguments: list<array{name: string, required: bool}>}>
     */
    public function makeCommandList(): array
    {
        return $this->makeCommandService->commandList();
    }

    /**
     * @param  array<string, mixed>  $arguments
     */
    public function makeCommandQueue(string $command, array $arguments): string
    {
        return $this->makeCommandService->queueCommand($command, $arguments);
    }

    /**
     * @param  array<string, mixed>  $arguments
     */
    public function makeCommandValidate(string $command, array $arguments): void
    {
        $this->makeCommandService->validateCommand($command, $arguments);
    }

    /**
     * @return array<string, mixed>
     */
    public function moduleSettings(): array
    {
        return $this->moduleSettingsService->settings();
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public function updateModuleSettings(array $settings): array
    {
        return $this->moduleSettingsService->update($settings);
    }
}
