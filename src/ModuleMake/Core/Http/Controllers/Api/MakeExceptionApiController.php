<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeExceptionRequest;
use Modules\ModuleMake\Make;

class MakeExceptionApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeExceptionRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:exception');
    }
}
