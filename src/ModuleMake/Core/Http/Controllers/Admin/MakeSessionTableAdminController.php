<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeSessionTableRequest;
use Modules\ModuleMake\Make;

class MakeSessionTableAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeSessionTableRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:session-table');
    }
}
