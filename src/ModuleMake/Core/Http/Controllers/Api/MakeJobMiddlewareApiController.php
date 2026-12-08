<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeJobMiddlewareRequest;
use Modules\ModuleMake\Make;

class MakeJobMiddlewareApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeJobMiddlewareRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:job-middleware');
    }
}
