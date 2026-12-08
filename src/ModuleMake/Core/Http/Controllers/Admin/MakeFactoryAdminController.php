<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeFactoryRequest;
use Modules\ModuleMake\Make;

class MakeFactoryAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeFactoryRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:factory');
    }
}
