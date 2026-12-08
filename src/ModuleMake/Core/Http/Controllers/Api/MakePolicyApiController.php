<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakePolicyRequest;
use Modules\ModuleMake\Make;

class MakePolicyApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakePolicyRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:policy');
    }
}
