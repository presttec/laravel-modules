<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeRuleRequest;
use Modules\ModuleMake\Make;

class ModuleMakeRuleApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeRuleRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:rule');
    }
}
