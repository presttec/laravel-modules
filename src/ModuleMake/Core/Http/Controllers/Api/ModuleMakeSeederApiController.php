<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeSeederRequest;
use Modules\ModuleMake\Make;

class ModuleMakeSeederApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeSeederRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:seeder');
    }
}
