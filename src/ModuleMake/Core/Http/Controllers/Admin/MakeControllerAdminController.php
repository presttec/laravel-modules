<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeControllerRequest;
use Modules\ModuleMake\Make;

class MakeControllerAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeControllerRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:controller');
    }
}
