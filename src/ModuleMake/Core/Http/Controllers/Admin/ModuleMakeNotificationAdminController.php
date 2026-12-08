<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeNotificationRequest;
use Modules\ModuleMake\Make;

class ModuleMakeNotificationAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeNotificationRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:notification');
    }
}
