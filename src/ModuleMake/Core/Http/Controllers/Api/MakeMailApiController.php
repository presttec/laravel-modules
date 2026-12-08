<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeMailRequest;
use Modules\ModuleMake\Make;

class MakeMailApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeMailRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:mail');
    }
}
