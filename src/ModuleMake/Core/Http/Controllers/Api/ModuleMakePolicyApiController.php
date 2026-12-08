<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakePolicyRequest;
use Modules\ModuleMake\Make;

class ModuleMakePolicyApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakePolicyRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:policy');
    }
}
