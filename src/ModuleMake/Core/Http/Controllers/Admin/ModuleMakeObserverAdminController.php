<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeObserverRequest;
use Modules\ModuleMake\Make;

class ModuleMakeObserverAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeObserverRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:observer');
    }
}
