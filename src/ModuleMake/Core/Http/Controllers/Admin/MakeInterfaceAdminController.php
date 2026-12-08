<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeInterfaceRequest;
use Modules\ModuleMake\Make;

class MakeInterfaceAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeInterfaceRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:interface');
    }
}
