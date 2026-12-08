<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeNotificationRequest;
use Modules\ModuleMake\Make;

class ModuleMakeNotificationApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeNotificationRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:notification');
    }
}
