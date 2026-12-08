<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeMiddlewareRequest;
use Modules\ModuleMake\Make;

class ModuleMakeMiddlewareApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeMiddlewareRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:middleware');
    }
}
