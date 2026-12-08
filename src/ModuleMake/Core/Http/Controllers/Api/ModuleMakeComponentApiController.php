<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeComponentRequest;
use Modules\ModuleMake\Make;

class ModuleMakeComponentApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeComponentRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:component');
    }
}
