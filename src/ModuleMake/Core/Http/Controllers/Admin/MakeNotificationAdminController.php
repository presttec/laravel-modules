<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeNotificationRequest;
use Modules\ModuleMake\Make;

class MakeNotificationAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeNotificationRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:notification');
    }
}
