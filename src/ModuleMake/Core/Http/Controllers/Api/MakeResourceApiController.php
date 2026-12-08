<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeResourceRequest;
use Modules\ModuleMake\Make;

class MakeResourceApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeResourceRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:resource');
    }
}
