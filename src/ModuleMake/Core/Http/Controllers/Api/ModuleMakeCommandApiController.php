<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeCommandRequest;
use Modules\ModuleMake\Make;

class ModuleMakeCommandApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeCommandRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:command');
    }
}
