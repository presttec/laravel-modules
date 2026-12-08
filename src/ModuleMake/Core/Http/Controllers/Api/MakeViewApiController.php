<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeViewRequest;
use Modules\ModuleMake\Make;

class MakeViewApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeViewRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:view');
    }
}
