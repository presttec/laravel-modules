<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeProviderRequest;
use Modules\ModuleMake\Make;

class ModuleMakeProviderAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeProviderRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:provider');
    }
}
