<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeRuleRequest;
use Modules\ModuleMake\Make;

class MakeRuleApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeRuleRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:rule');
    }
}
