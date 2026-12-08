<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeScopeRequest;
use Modules\ModuleMake\Make;

class ModuleMakeScopeApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeScopeRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:scope');
    }
}
