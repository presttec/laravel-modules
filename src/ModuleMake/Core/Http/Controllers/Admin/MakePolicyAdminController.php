<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakePolicyRequest;
use Modules\ModuleMake\Make;

class MakePolicyAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakePolicyRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:policy');
    }
}
