<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeClassRequest;
use Modules\ModuleMake\Make;

class ModuleMakeClassApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeClassRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:class');
    }
}
