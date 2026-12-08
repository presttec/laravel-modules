<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeRequestRequest;
use Modules\ModuleMake\Make;

class MakeRequestAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeRequestRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:request');
    }
}
