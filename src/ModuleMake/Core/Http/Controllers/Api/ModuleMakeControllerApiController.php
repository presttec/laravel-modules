<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeControllerRequest;
use Modules\ModuleMake\Make;

class ModuleMakeControllerApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeControllerRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:controller');
    }
}
