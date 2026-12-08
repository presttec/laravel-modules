<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeViewRequest;
use Modules\ModuleMake\Make;

class MakeViewAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeViewRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:view');
    }
}
