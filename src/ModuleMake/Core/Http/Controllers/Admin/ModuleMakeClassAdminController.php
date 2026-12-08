<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeClassRequest;
use Modules\ModuleMake\Make;

class ModuleMakeClassAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeClassRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:class');
    }
}
