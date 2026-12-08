<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeExceptionRequest;
use Modules\ModuleMake\Make;

class ModuleMakeExceptionApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeExceptionRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:exception');
    }
}
