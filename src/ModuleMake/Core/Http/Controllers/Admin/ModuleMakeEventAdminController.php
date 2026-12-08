<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeEventRequest;
use Modules\ModuleMake\Make;

class ModuleMakeEventAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeEventRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:event');
    }
}
