<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeNotificationsTableRequest;
use Modules\ModuleMake\Make;

class MakeNotificationsTableAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeNotificationsTableRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:notifications-table');
    }
}
