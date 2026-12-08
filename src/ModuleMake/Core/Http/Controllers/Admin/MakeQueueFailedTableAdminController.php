<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeQueueFailedTableRequest;
use Modules\ModuleMake\Make;

class MakeQueueFailedTableAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeQueueFailedTableRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:queue-failed-table');
    }
}
