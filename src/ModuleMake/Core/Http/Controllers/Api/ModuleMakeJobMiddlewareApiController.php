<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeJobMiddlewareRequest;
use Modules\ModuleMake\Make;

class ModuleMakeJobMiddlewareApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeJobMiddlewareRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:job-middleware');
    }
}
