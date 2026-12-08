<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeResourceRequest;
use Modules\ModuleMake\Make;

class ModuleMakeResourceAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeResourceRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:resource');
    }
}
