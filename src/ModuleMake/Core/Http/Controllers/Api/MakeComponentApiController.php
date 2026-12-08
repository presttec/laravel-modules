<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeComponentRequest;
use Modules\ModuleMake\Make;

class MakeComponentApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeComponentRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:component');
    }
}
