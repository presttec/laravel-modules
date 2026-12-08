<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeMiddlewareRequest;
use Modules\ModuleMake\Make;

class ModuleMakeMiddlewareAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeMiddlewareRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:middleware');
    }
}
