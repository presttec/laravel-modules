<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeExceptionRequest;
use Modules\ModuleMake\Make;

class ModuleMakeExceptionAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeExceptionRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:exception');
    }
}
