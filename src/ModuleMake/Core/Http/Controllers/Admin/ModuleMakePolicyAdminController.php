<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakePolicyRequest;
use Modules\ModuleMake\Make;

class ModuleMakePolicyAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakePolicyRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:policy');
    }
}
