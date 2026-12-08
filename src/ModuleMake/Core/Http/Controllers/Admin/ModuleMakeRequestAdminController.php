<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeRequestRequest;
use Modules\ModuleMake\Make;

class ModuleMakeRequestAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeRequestRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:request');
    }
}
