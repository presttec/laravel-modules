<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeTestRequest;
use Modules\ModuleMake\Make;

class ModuleMakeTestAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeTestRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:test');
    }
}
