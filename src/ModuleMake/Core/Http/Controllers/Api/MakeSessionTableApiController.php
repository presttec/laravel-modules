<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeSessionTableRequest;
use Modules\ModuleMake\Make;

class MakeSessionTableApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeSessionTableRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:session-table');
    }
}
