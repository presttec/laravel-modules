<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeCastRequest;
use Modules\ModuleMake\Make;

class MakeCastApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeCastRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:cast');
    }
}
