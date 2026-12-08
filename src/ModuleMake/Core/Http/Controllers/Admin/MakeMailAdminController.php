<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeMailRequest;
use Modules\ModuleMake\Make;

class MakeMailAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeMailRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:mail');
    }
}
