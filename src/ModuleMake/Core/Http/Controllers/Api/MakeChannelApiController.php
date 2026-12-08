<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeChannelRequest;
use Modules\ModuleMake\Make;

class MakeChannelApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeChannelRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:channel');
    }
}
