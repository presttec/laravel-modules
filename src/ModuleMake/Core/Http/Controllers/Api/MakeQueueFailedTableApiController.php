<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeQueueFailedTableRequest;
use Modules\ModuleMake\Make;

class MakeQueueFailedTableApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeQueueFailedTableRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:queue-failed-table');
    }
}
