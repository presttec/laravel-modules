<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeObserverRequest;
use Modules\ModuleMake\Make;

class MakeObserverApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeObserverRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:observer');
    }
}
