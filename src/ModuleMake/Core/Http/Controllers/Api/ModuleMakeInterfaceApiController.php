<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeInterfaceRequest;
use Modules\ModuleMake\Make;

class ModuleMakeInterfaceApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeInterfaceRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:interface');
    }
}
