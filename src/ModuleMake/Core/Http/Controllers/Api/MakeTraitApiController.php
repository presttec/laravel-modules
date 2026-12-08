<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeTraitRequest;
use Modules\ModuleMake\Make;

class MakeTraitApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeTraitRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:trait');
    }
}
