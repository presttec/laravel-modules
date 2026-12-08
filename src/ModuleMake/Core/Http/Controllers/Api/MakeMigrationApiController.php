<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\ApiMakeMigrationRequest;
use Modules\ModuleMake\Make;

class MakeMigrationApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiMakeMigrationRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'make:migration');
    }
}
