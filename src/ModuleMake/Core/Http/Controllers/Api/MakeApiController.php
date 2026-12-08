<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Make;

class MakeApiController extends Controller
{
    use ApiResponse;

    public function __invoke(Make $module): JsonResponse
    {
        return $this->apiSuccess($module->makeCommandList());
    }
}
