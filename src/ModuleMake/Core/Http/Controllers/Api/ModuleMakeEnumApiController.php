<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeEnumRequest;
use Modules\ModuleMake\Make;

class ModuleMakeEnumApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeEnumRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:enum');
    }
}
