<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeScopeRequest;
use Modules\ModuleMake\Make;

class MakeScopeApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeScopeRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:scope');
    }
}
