<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeListenerRequest;
use Modules\ModuleMake\Make;

class ModuleMakeListenerAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeListenerRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:listener');
    }
}
