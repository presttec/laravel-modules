<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeChannelRequest;
use Modules\ModuleMake\Make;

class ModuleMakeChannelApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeChannelRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:channel');
    }
}
