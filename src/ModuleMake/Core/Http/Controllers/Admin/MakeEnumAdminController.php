<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeEnumRequest;
use Modules\ModuleMake\Make;

class MakeEnumAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeEnumRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:enum');
    }
}
