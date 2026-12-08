<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeFactoryRequest;
use Modules\ModuleMake\Make;

class ModuleMakeFactoryAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeFactoryRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:factory');
    }
}
