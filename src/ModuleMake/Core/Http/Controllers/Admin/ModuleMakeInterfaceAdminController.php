<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeInterfaceRequest;
use Modules\ModuleMake\Make;

class ModuleMakeInterfaceAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeInterfaceRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:interface');
    }
}
