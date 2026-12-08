<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeNotificationRequest;
use Modules\ModuleMake\Make;

class MakeNotificationApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeNotificationRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:notification');
    }
}
