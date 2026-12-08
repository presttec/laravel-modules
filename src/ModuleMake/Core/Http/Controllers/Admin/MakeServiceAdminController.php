<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeServiceRequest;
use Modules\ModuleMake\Make;

class MakeServiceAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeServiceRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:service');
    }
}
