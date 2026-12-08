<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeServiceRequest;
use Modules\ModuleMake\Make;

class MakeServiceApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeServiceRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:service');
    }
}
