<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeServiceRequest;
use Modules\ModuleMake\Make;

class ModuleMakeServiceApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeServiceRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:service');
    }
}
