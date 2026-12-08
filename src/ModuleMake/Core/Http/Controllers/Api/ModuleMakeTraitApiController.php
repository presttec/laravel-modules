<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeTraitRequest;
use Modules\ModuleMake\Make;

class ModuleMakeTraitApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeTraitRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:trait');
    }
}
