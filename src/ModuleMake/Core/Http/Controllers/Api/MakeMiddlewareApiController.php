<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeMiddlewareRequest;
use Modules\ModuleMake\Make;

class MakeMiddlewareApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeMiddlewareRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:middleware');
    }
}
