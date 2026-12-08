<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeMailRequest;
use Modules\ModuleMake\Make;

class ModuleMakeMailAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeMailRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:mail');
    }
}
