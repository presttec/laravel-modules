<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeQueueBatchesTableRequest;
use Modules\ModuleMake\Make;

class MakeQueueBatchesTableApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeQueueBatchesTableRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:queue-batches-table');
    }
}
