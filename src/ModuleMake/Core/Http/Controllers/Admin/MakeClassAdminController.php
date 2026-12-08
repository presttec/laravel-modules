<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeClassRequest;
use Modules\ModuleMake\Make;

class MakeClassAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeClassRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:class');
    }
}
