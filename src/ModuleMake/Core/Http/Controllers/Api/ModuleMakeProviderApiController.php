<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeProviderRequest;
use Modules\ModuleMake\Make;

class ModuleMakeProviderApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeProviderRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:provider');
    }
}
