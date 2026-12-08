<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeScopeRequest;
use Modules\ModuleMake\Make;

class ModuleMakeScopeAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeScopeRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:scope');
    }
}
