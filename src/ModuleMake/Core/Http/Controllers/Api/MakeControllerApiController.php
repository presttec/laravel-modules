<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeControllerRequest;
use Modules\ModuleMake\Make;

class MakeControllerApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeControllerRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:controller');
    }
}
