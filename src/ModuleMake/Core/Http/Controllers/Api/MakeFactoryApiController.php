<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeFactoryRequest;
use Modules\ModuleMake\Make;

class MakeFactoryApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeFactoryRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:factory');
    }
}
