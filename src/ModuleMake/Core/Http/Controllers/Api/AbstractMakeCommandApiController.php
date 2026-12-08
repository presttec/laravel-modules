<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\MakeCommandRequest;
use Modules\ModuleMake\Make;

abstract class AbstractMakeCommandApiController extends Controller
{
    use ApiResponse;

    protected function queueCommand(
        MakeCommandRequest $request,
        Make $module,
        string $command,
    ): JsonResponse {
        $jobId = $module->makeCommandQueue($command, $request->validated('arguments', []));

        return $this->apiSuccess(['job_id' => $jobId], 'Command queued.', 202);
    }
}
