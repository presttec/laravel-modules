<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeCommandRequest;
use Modules\ModuleMake\Make;

class ModuleMakeCommandAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeCommandRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:command');
    }
}
