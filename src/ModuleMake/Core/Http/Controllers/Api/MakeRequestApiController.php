<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeRequestRequest;
use Modules\ModuleMake\Make;

class MakeRequestApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeRequestRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:request');
    }
}
