<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeTestRequest;
use Modules\ModuleMake\Make;

class MakeTestApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeTestRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:test');
    }
}
