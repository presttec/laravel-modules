<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeTestRequest;
use Modules\ModuleMake\Make;

class ModuleMakeTestApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeTestRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:test');
    }
}
