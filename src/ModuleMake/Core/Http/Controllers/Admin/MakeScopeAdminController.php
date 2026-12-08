<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeScopeRequest;
use Modules\ModuleMake\Make;

class MakeScopeAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeScopeRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:scope');
    }
}
