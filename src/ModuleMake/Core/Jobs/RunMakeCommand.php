<?php


namespace Modules\ModuleMake\Core\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Modules\ModuleMake\Core\Services\MakeCommandService;

class RunMakeCommand implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    /**
     * @param  array<string, mixed>  $arguments
     */
    public function __construct(
        public readonly string $command,
        public readonly array $arguments,
        public readonly string $jobId,
    ) {}

    public function handle(MakeCommandService $service): void
    {
        $service->executeCommand($this->command, $this->arguments);
    }
}
