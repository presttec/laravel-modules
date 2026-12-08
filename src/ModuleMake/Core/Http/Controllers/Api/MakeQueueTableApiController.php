<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeQueueTableRequest;
use Modules\ModuleMake\Make;

class MakeQueueTableApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeQueueTableRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:queue-table');
    }
}
