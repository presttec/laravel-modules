<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeComponentRequest;
use Modules\ModuleMake\Make;

class ModuleMakeComponentAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeComponentRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:component');
    }
}
