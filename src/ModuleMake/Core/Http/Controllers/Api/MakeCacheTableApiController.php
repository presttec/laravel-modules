<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeCacheTableRequest;
use Modules\ModuleMake\Make;

class MakeCacheTableApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeCacheTableRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:cache-table');
    }
}
