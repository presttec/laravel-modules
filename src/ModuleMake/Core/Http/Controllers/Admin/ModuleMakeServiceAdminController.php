<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeServiceRequest;
use Modules\ModuleMake\Make;

class ModuleMakeServiceAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeServiceRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:service');
    }
}
