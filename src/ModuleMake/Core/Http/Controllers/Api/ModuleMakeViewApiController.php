<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeViewRequest;
use Modules\ModuleMake\Make;

class ModuleMakeViewApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeViewRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:view');
    }
}
