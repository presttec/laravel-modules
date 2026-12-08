<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeControllerRequest;
use Modules\ModuleMake\Make;

class ModuleMakeControllerAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeControllerRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:controller');
    }
}
