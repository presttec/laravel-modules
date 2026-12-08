<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeCommandRequest;
use Modules\ModuleMake\Make;

class MakeCommandApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeCommandRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:command');
    }
}
