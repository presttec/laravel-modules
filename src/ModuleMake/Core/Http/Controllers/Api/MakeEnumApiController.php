<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeEnumRequest;
use Modules\ModuleMake\Make;

class MakeEnumApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeEnumRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:enum');
    }
}
