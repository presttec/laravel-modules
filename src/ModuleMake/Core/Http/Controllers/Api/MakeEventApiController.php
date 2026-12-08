<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeEventRequest;
use Modules\ModuleMake\Make;

class MakeEventApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeEventRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:event');
    }
}
