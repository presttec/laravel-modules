<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeTraitRequest;
use Modules\ModuleMake\Make;

class ModuleMakeTraitAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeTraitRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:trait');
    }
}
