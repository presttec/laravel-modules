<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeFactoryRequest;
use Modules\ModuleMake\Make;

class ModuleMakeFactoryApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeFactoryRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:factory');
    }
}
