<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeClassRequest;
use Modules\ModuleMake\Make;

class MakeClassApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeClassRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:class');
    }
}
