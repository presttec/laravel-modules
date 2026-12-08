<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeCastRequest;
use Modules\ModuleMake\Make;

class ModuleMakeCastApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeCastRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:cast');
    }
}
