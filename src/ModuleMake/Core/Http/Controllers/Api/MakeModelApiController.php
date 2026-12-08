<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeModelRequest;
use Modules\ModuleMake\Make;

class MakeModelApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeModelRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:model');
    }
}
