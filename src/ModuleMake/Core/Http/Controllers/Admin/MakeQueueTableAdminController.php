<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeQueueTableRequest;
use Modules\ModuleMake\Make;

class MakeQueueTableAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeQueueTableRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:queue-table');
    }
}
