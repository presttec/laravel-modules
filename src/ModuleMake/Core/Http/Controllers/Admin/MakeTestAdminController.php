<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeTestRequest;
use Modules\ModuleMake\Make;

class MakeTestAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeTestRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:test');
    }
}
