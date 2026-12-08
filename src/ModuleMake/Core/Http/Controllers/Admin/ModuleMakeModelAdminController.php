<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeModelRequest;
use Modules\ModuleMake\Make;

class ModuleMakeModelAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeModelRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:model');
    }
}
