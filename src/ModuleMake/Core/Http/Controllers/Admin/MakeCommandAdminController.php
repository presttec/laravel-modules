<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeCommandRequest;
use Modules\ModuleMake\Make;

class MakeCommandAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeCommandRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:command');
    }
}
