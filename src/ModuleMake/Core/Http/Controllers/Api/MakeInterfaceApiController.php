<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeInterfaceRequest;
use Modules\ModuleMake\Make;

class MakeInterfaceApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeInterfaceRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:interface');
    }
}
