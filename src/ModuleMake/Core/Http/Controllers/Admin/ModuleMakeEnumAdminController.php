<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeEnumRequest;
use Modules\ModuleMake\Make;

class ModuleMakeEnumAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeEnumRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:enum');
    }
}
