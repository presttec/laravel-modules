<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeMailRequest;
use Modules\ModuleMake\Make;

class ModuleMakeMailApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeMailRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:mail');
    }
}
