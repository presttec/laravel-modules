<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeListenerRequest;
use Modules\ModuleMake\Make;

class MakeListenerApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeListenerRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:listener');
    }
}
