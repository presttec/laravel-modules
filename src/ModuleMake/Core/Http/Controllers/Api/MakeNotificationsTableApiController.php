<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeNotificationsTableRequest;
use Modules\ModuleMake\Make;

class MakeNotificationsTableApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeNotificationsTableRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:notifications-table');
    }
}
