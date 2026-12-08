<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeJobMiddlewareRequest;
use Modules\ModuleMake\Make;

class ModuleMakeJobMiddlewareAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeJobMiddlewareRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:job-middleware');
    }
}
