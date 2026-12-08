<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeViewRequest;
use Modules\ModuleMake\Make;

class ModuleMakeViewAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeViewRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:view');
    }
}
