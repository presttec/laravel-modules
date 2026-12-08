<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeComponentRequest;
use Modules\ModuleMake\Make;

class MakeComponentAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeComponentRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:component');
    }
}
