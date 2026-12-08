<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeModelRequest;
use Modules\ModuleMake\Make;

class MakeModelAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeModelRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:model');
    }
}
