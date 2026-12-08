<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeObserverRequest;
use Modules\ModuleMake\Make;

class ModuleMakeObserverApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeObserverRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:observer');
    }
}
