<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiModuleMakeMigrationRequest;
use Modules\ModuleMake\Make;

class ModuleMakeMigrationApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiModuleMakeMigrationRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:migration');
    }
}
