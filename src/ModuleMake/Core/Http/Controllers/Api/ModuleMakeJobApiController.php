<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeJobRequest;
use Modules\ModuleMake\Make;

class ModuleMakeJobApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeJobRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:job');
    }
}
