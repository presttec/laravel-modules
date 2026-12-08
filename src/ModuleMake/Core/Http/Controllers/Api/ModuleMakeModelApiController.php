<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeModelRequest;
use Modules\ModuleMake\Make;

class ModuleMakeModelApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeModelRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:model');
    }
}
